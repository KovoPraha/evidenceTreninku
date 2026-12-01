<?php

declare(strict_types=1);

namespace Tests\Unit;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/bin/import-new-member-profiles.php';
require_once dirname(__DIR__, 2) . '/includes/person_match.php';
require_once dirname(__DIR__, 2) . '/includes/person_sensitive.php';
require_once dirname(__DIR__, 2) . '/includes/sportovec_history_lib.php';
require_once dirname(__DIR__, 2) . '/includes/club_event_notification.php';

final class NewMemberImportTest extends TestCase
{
    public function testFourPendingProfilesWithMissingFieldsQueueExactlyFourNoticesAndBlockReplay(): void
    {
        $pdo = $this->database();
        $rows = $this->rows();
        self::assertCount(4, \newMemberImportValidate(['batch' => 'NEW-MEMBER-IMPORT-01-20261201', 'rows' => $rows]));
        self::assertTrue(\newMemberImportPreflight($pdo, $rows)['ok']);
        $pdo->beginTransaction();
        foreach ($rows as $row) {
            $personId = \newMemberImportCreatePerson($pdo, $row);
            \newMemberImportQueueNotice($pdo, $row, $personId);
        }
        $pdo->commit();
        self::assertSame(4, (int)$pdo->query('SELECT COUNT(*) FROM sportovci')->fetchColumn());
        self::assertSame(4, (int)$pdo->query('SELECT COUNT(*) FROM club_event_notifications')->fetchColumn());
        self::assertSame(4, (int)$pdo->query("SELECT COUNT(*) FROM sportovci WHERE stav_clenstvi='cekajici' AND stav_manualni=1")->fetchColumn());
        self::assertSame(1, (int)$pdo->query("SELECT COUNT(*) FROM sportovci WHERE jmeno='Test3' AND narozeni IS NULL")->fetchColumn());
        $repeat = \newMemberImportPreflight($pdo, $rows);
        self::assertFalse($repeat['ok']);
        self::assertSame('exact', $repeat['rows'][0]['name_candidates'][0]['level']);
        self::assertTrue($repeat['rows'][0]['name_candidates'][0]['email_match']);
        self::assertTrue($repeat['rows'][0]['name_candidates'][0]['phone_match']);
        self::assertNull($repeat['rows'][2]['name_candidates'][0]['birth_date_match']);
        self::assertArrayNotHasKey('email', $repeat['rows'][0]['name_candidates'][0]);
    }

    public function testReusesTwoConfirmedActiveProfilesAndCreatesOnlyTwoPendingProfiles(): void
    {
        $pdo = $this->database();
        $rows = $this->rows();
        $firstId = \newMemberImportCreatePerson($pdo, $rows[0]);
        $thirdId = \newMemberImportCreatePerson($pdo, $rows[2]);
        $pdo->exec("UPDATE sportovci SET stav_clenstvi='aktivni' WHERE id IN ($firstId,$thirdId)");
        $pdo->exec("UPDATE sportovci SET narozeni='2015-03-04' WHERE id=$thirdId");
        $rows[0]['phone'] = '777999999'; // Existing parent email and identity still match; phone may be outdated.
        $rows[0]['expected_existing_id'] = $firstId;
        $rows[1]['expected_existing_id'] = null;
        $rows[2]['expected_existing_id'] = $thirdId;
        $rows[3]['expected_existing_id'] = null;
        self::assertCount(4, \newMemberImportValidate(['batch' => 'NEW-MEMBER-IMPORT-01-20261201',
            'notice_existing' => true, 'rows' => $rows]));
        $preview = \newMemberImportPreflight($pdo, $rows);
        self::assertTrue($preview['ok']);
        self::assertSame(['reuse', 'create', 'reuse', 'create'], array_column($preview['rows'], 'action'));
        self::assertFalse($preview['rows'][0]['name_candidates'][0]['phone_match']);
        self::assertTrue($preview['rows'][2]['name_candidates'][0]['existing_birth_date_present']);
        $pdo->beginTransaction();
        foreach ($rows as $row) {
            $reused = $row['expected_existing_id'] !== null;
            $personId = $reused ? $row['expected_existing_id'] : \newMemberImportCreatePerson($pdo, $row);
            \newMemberImportQueueNotice($pdo, $row, $personId, $reused);
        }
        $pdo->commit();
        self::assertSame(4, (int)$pdo->query('SELECT COUNT(*) FROM sportovci')->fetchColumn());
        self::assertSame(2, (int)$pdo->query("SELECT COUNT(*) FROM sportovci WHERE stav_clenstvi='aktivni'")->fetchColumn());
        self::assertSame(4, (int)$pdo->query('SELECT COUNT(*) FROM club_event_notifications')->fetchColumn());
        self::assertSame(2, (int)$pdo->query("SELECT COUNT(*) FROM club_event_notifications WHERE notification_type='member_profile_confirmed'")->fetchColumn());
        self::assertFalse(\newMemberImportPreflight($pdo, $rows)['ok']);
    }

    public function testSendsOnlyFourExactNoticesAndBlocksReplay(): void
    {
        $pdo = $this->database();
        $rows = $this->rows();
        foreach ($rows as $index => &$row) {
            $reused = $index === 0 || $index === 2;
            $id = \newMemberImportCreatePerson($pdo, $row);
            if ($reused) {
                $pdo->exec("UPDATE sportovci SET stav_clenstvi='aktivni' WHERE id=$id");
                $row['expected_existing_id'] = $id;
            } else {
                $row['expected_existing_id'] = null;
            }
            \newMemberImportQueueNotice($pdo, $row, $id, $reused);
        }
        unset($row);
        $pdo->exec("INSERT INTO club_event_notifications (dedupe_key,notification_type,recipient_email,"
            . "recipient_name,subject_plain,body_plain) VALUES ('unrelated','other','other@example.test',"
            . "'Other','Other','Other')");
        $recipients = [];
        $result = \newMemberImportSend($pdo, $rows, function ($email, $subject, $body) use (&$recipients): bool {
            $recipients[] = $email;
            return $subject === 'Potvrzení evidence' && $body === 'Profil založen.';
        });
        self::assertSame(['ok' => true, 'targeted_count' => 4, 'sent_count' => 4, 'failed_count' => 0], $result);
        self::assertSame(array_column($rows, 'email'), $recipients);
        self::assertSame(4, (int)$pdo->query("SELECT COUNT(*) FROM club_event_notifications WHERE status='sent'")->fetchColumn());
        self::assertSame('pending', $pdo->query("SELECT status FROM club_event_notifications WHERE dedupe_key='unrelated'")->fetchColumn());
        $this->expectException(\RuntimeException::class);
        \newMemberImportSend($pdo, $rows, static fn (): bool => true);
    }

    private function database(): PDO
    {
        $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        $pdo->exec(<<<'SQL'
            CREATE TABLE sportovci(id INTEGER PRIMARY KEY AUTOINCREMENT,
                jmeno TEXT NOT NULL,prijmeni TEXT NOT NULL,narozeni TEXT NULL,email TEXT NOT NULL,
                telefon TEXT NULL,hash TEXT NOT NULL,uci INTEGER NOT NULL,stav_clenstvi TEXT NOT NULL,
                stav_manualni INTEGER NOT NULL,rc TEXT NULL,adresa_ulice TEXT NULL,adresa_cp TEXT NULL,
                adresa_co TEXT NULL,adresa_obec TEXT NULL,adresa_psc TEXT NULL,kis_external_id TEXT NULL)
            SQL);
        $pdo->exec('CREATE TABLE osoba_citlive_udaje(id INTEGER PRIMARY KEY AUTOINCREMENT,sportovec_id INTEGER,rc_blind_index BLOB)');
        $pdo->exec(<<<'SQL'
            CREATE TABLE club_event_notifications(id INTEGER PRIMARY KEY AUTOINCREMENT,
                dedupe_key TEXT UNIQUE,notification_type TEXT,recipient_email TEXT,recipient_name TEXT,
                subject_plain TEXT,body_plain TEXT,status TEXT DEFAULT 'pending',attempts INTEGER DEFAULT 0,
                sent_at TEXT NULL,available_at TEXT DEFAULT CURRENT_TIMESTAMP,claimed_at TEXT NULL,
                claim_token TEXT NULL,last_error TEXT NULL,updated_at TEXT NULL)
            SQL);
        $pdo->exec(<<<'SQL'
            CREATE TABLE sportovec_history(id INTEGER PRIMARY KEY AUTOINCREMENT,
                sportovec_id INTEGER,created_by INTEGER,source TEXT,event_type TEXT,title TEXT,detail TEXT,
                old_json TEXT,new_json TEXT,ref_table TEXT,ref_id INTEGER)
            SQL);
        return $pdo;
    }

    private function rows(): array
    {
        $rows = [];
        for ($i = 1; $i <= 4; $i++) {
            $rows[] = ['source_row' => $i, 'first_name' => 'Test' . $i, 'last_name' => 'Dite' . $i,
                'birth_date' => $i === 3 ? null : '2015-01-02', 'birth_number' => null,
                'address' => ['street' => null, 'house_number' => null, 'orientation_number' => null,
                    'city' => null, 'postal_code' => null], 'email' => "rodic{$i}@example.test",
                'phone' => '77700000' . $i, 'subject' => 'Potvrzení evidence', 'body' => 'Profil založen.'];
        }
        return $rows;
    }
}
