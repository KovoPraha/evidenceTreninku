<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;
use Tests\Support\ParentJourneyNotificationFixture;

require_once dirname(__DIR__, 2) . '/includes/account_person_claim.php';
require_once dirname(__DIR__, 2) . '/includes/club_event_notification.php';
require_once dirname(__DIR__, 2) . '/includes/staff_notification_worker.php';

final class StaffNotificationsTest extends TestCase
{
    private function database(): PDO
    {
        $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        $pdo->exec('PRAGMA foreign_keys=ON');
        $pdo->exec("CREATE TABLE treneri(id INTEGER PRIMARY KEY,jmeno TEXT,email TEXT,aktivni INTEGER,technical_email INTEGER DEFAULT 0);
            CREATE TABLE staff_user_positions(trainer_id INTEGER,position_code TEXT);
            CREATE TABLE staff_superadmins(trainer_id INTEGER);
            CREATE TABLE verejni_uzivatele(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT,email TEXT,aktivni INTEGER,email_overeno INTEGER);
            CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT,narozeni TEXT);
            CREATE TABLE account_person_roles(id INTEGER PRIMARY KEY);
            INSERT INTO treneri(id,jmeno,email,aktivni) VALUES
                (1,'LOCALHOST Registrář','registrar@example.test',1),
                (2,'LOCALHOST\nDruhý','second@example.test',1),
                (3,'LOCALHOST Superadmin','super@example.test',1),
                (4,'LOCALHOST Trenér','coach@example.test',1),
                (5,'LOCALHOST Neaktivní','inactive@example.test',0);
            INSERT INTO staff_user_positions VALUES(1,'registrar'),(2,'registrar'),(4,'coach'),(5,'registrar');
            INSERT INTO staff_superadmins VALUES(3);
            INSERT INTO verejni_uzivatele VALUES(41,'Jana\r\nMarie','Žadatelová','family@example.test',1,1);");
        $migration = require dirname(__DIR__, 2) . '/migrations/20260802233000_account_person_claim_requests.php';
        $migration['up']($pdo);
        $migration = require dirname(__DIR__, 2) . '/migrations/20260816143000_athlete_registration_foundation.php';
        $migration['up']($pdo);
        ParentJourneyNotificationFixture::install($pdo);
        $migration = require dirname(__DIR__, 2) . '/migrations/20261106090000_staff_notifications.php';
        $migration['up']($pdo);
        $pdo->exec('CREATE TABLE monthly_membership_overdue_alerts(id INTEGER PRIMARY KEY,charge_id INTEGER,status TEXT)');
        $migration['up']($pdo);
        self::assertTrue($migration['verify']($pdo));
        return $pdo;
    }

    private function submit(PDO $pdo): int
    {
        return \accountPersonClaimSubmit($pdo, 41, 'guardian', "Petr\tJan", 'Sportovec', '2014-01-01', 'Soukromá poznámka')['id'];
    }

    public function testAtomicEventFanOutAndRepeatDoesNotDuplicateMail(): void
    {
        $pdo = $this->database();
        $id = $this->submit($pdo);
        self::assertSame($id, $this->submit($pdo));
        self::assertSame(1, (int)$pdo->query('SELECT COUNT(*) FROM staff_notification_events')->fetchColumn());
        self::assertSame(0, (int)$pdo->query('SELECT COUNT(*) FROM club_event_notifications')->fetchColumn());
        $result = \staffNotificationSync($pdo);
        self::assertSame(2, $result['recipients']);
        self::assertSame(2, $result['emails']);
        self::assertSame(0, \staffNotificationSync($pdo)['emails']);
        self::assertSame(1, \staffNotificationInbox($pdo, 1)['unread']);
        self::assertSame(0, \staffNotificationInbox($pdo, 3)['unread']);
        self::assertSame(0, \staffNotificationInbox($pdo, 4)['unread']);
        $sent = [];
        $drain = \staffNotificationDrain($pdo, static function ($email, $subject, $body) use (&$sent): bool {
            $sent[$email] = [$subject, $body];
            return true;
        });
        self::assertSame(2, $drain['sent']);
        foreach ($pdo->query('SELECT body_plain FROM club_event_notifications')->fetchAll(PDO::FETCH_COLUMN) as $storedBody) {
            self::assertStringNotContainsString('Žadatelová', $storedBody);
            self::assertStringNotContainsString('Petr', $storedBody);
        }
        $expectedRecipients = [
            1 => ['registrar@example.test', 'LOCALHOST Registrář'],
            2 => ['second@example.test', 'LOCALHOST Druhý'],
        ];
        foreach ($expectedRecipients as $trainerId => [$address, $name]) {
            $notice = \staffNotificationInbox($pdo, $trainerId)['items'][0];
            self::assertArrayHasKey($address, $sent);
            [$subject, $body] = $sent[$address];
            self::assertStringContainsString('Žádost o propojení účtu se sportovcem #' . $id, $subject);
            self::assertStringContainsString('Žádost o propojení účtu se sportovcem', $body);
            self::assertStringContainsString("Pracovní účet: $name (#$trainerId)", $body);
            self::assertStringContainsString('registrář', $body);
            self::assertStringContainsString('Účet žadatele: #41', $body);
            self::assertStringContainsString('staff_notifications.php?notice=' . $notice['id'], $body);
            self::assertStringContainsString('Žadatel: Jana Marie Žadatelová', $body);
            self::assertStringContainsString('Sportovec uvedený v žádosti: Petr Jan Sportovec', $body);
            self::assertStringNotContainsString('Žadatelová', $subject);
            self::assertStringNotContainsString('Petr', $subject);
            foreach (['2014-01-01', 'Soukromá poznámka', 'family@example.test'] as $private) {
                self::assertStringNotContainsString($private, $subject . "\n" . $body);
            }
        }
    }

    public function testFinanceNoticeKeepsItsOwnTextAndPersonalLink(): void
    {
        $pdo = $this->database();
        $pdo->exec("INSERT INTO staff_user_positions VALUES(4,'finance_manager')");
        $pdo->exec("INSERT INTO monthly_membership_overdue_alerts VALUES(22,33,'pending')");
        self::assertSame(1, \staffNotificationSync($pdo)['emails']);
        $notice = \staffNotificationInbox($pdo, 4)['items'][0];
        $mail = $pdo->query('SELECT * FROM club_event_notifications')->fetch();
        self::assertSame('coach@example.test', $mail['recipient_email']);
        self::assertSame('KOVO Praha: Členský příspěvek po toleranci splatnosti #22', $mail['subject_plain']);
        self::assertStringContainsString('Zkontrolujte neuhrazený předpis', $mail['body_plain']);
        self::assertStringNotContainsString('Účet žadatele', $mail['body_plain']);
        self::assertStringContainsString('staff_notifications.php?notice=' . $notice['id'], $mail['body_plain']);
    }

    public function testLegacyPendingMailAddsNamesOnlyForDirectDelivery(): void
    {
        $pdo = $this->database();
        $pdo->exec('CREATE TABLE password_reset_request_audit(id INTEGER PRIMARY KEY, created_at TEXT)');
        $migration = require dirname(__DIR__, 2) . '/migrations/20261124120000_mail_admin_unified.php';
        $migration['up']($pdo);
        $this->submit($pdo);
        \staffNotificationSync($pdo);
        $legacy = "Dobrý den,\n\nZkontrolujte žádost a ověřte vztah účtu ke sportovci.";
        $pdo->prepare('UPDATE club_event_notifications SET body_plain=?')->execute([$legacy]);
        $pdo->exec("UPDATE mail_admin_bcc_settings SET enabled_until=datetime('now','+1 hour') WHERE id=1");
        $pdo->exec("INSERT INTO mail_admin_bcc(source_type,source_id,bcc_email,actor_trainer_id,reason,expires_at)
            SELECT 'club',id,'copy@example.test',3,'LOCALHOST test',datetime('now','+1 hour')
            FROM club_event_notifications WHERE recipient_email='second@example.test'");
        $messages = [];
        $drain = \staffNotificationDrain($pdo, static function ($email, $subject, $body, $attachments, $bcc) use (&$messages): bool {
            $messages[$email] = ['body' => $body, 'bcc' => $bcc];
            return true;
        });
        self::assertSame(2, $drain['sent']);
        self::assertNull($messages['registrar@example.test']['bcc']);
        self::assertStringContainsString('Žadatel: Jana Marie Žadatelová', $messages['registrar@example.test']['body']);
        self::assertStringContainsString('Sportovec uvedený v žádosti: Petr Jan Sportovec', $messages['registrar@example.test']['body']);
        self::assertSame(['body' => $legacy, 'bcc' => 'copy@example.test'], $messages['second@example.test']);
        self::assertSame([$legacy, $legacy], $pdo->query('SELECT body_plain FROM club_event_notifications')->fetchAll(PDO::FETCH_COLUMN));
    }

    public function testMissingAccountNameKeepsTheApplicantReferenceAndAthleteName(): void
    {
        $pdo = $this->database();
        $pdo->exec("UPDATE verejni_uzivatele SET jmeno='', prijmeni=' ' WHERE id=41");
        $this->submit($pdo);
        \staffNotificationSync($pdo);
        $body = '';
        self::assertTrue(\clubEventNotificationProcessOne($pdo, static function ($email, $subject, $message) use (&$body): bool {
            $body = $message;
            return true;
        }));
        self::assertStringContainsString('Účet žadatele: #41', $body);
        self::assertStringContainsString('Žadatel: jméno neuvedeno', $body);
        self::assertStringNotContainsString('family@example.test', $body);
        self::assertStringContainsString('Sportovec uvedený v žádosti: Petr Jan Sportovec', $body);
    }

    public function testMissingEventSchemaRollsBackSourceSubmission(): void
    {
        $pdo = $this->database();
        $pdo->exec('DROP TABLE staff_notifications; DROP TABLE staff_notification_events');
        try {
            $this->submit($pdo);
            self::fail('Must not lose a required notification.');
        } catch (\AccountPersonClaimException) {
            self::assertSame(0, (int)$pdo->query('SELECT COUNT(*) FROM account_person_claim_requests')->fetchColumn());
            self::assertSame(0, (int)$pdo->query('SELECT COUNT(*) FROM account_person_claim_events')->fetchColumn());
        }
    }

    public function testStaffWorkerDoesNotDrainOrExpireUnrelatedQueueAndCountsReadCancellation(): void
    {
        $pdo = $this->database();
        $pdo->exec("INSERT INTO club_event_notifications(notification_type,recipient_email,recipient_name,subject_plain,body_plain,status,claimed_at)
            VALUES('unrelated','outside@example.test','','LOCALHOST','NEPLATIT','pending',NULL),
            ('unrelated','outside@example.test','','LOCALHOST','NEPLATIT','processing','2020-01-01 00:00:00')");
        $this->submit($pdo);
        \staffNotificationSync($pdo);
        $notice = \staffNotificationInbox($pdo, 1)['items'][0];
        \staffNotificationRead($pdo, 1, (int)$notice['id'], true);
        $sent = [];
        $result = \staffNotificationDrain($pdo, static function ($email) use (&$sent): bool {
            $sent[] = $email;
            return true;
        });
        self::assertSame(2, $result['processed']);
        self::assertSame(1, $result['sent']);
        self::assertSame(1, $result['cancelled']);
        self::assertSame(['second@example.test'], $sent);
        self::assertSame(['pending', 'processing'], $pdo->query("SELECT status FROM club_event_notifications WHERE notification_type='unrelated' ORDER BY id")->fetchAll(PDO::FETCH_COLUMN));
        self::assertSame(0, \staffNotificationDrain($pdo, static fn (): bool => true)['processed']);
        self::assertSame(1, \staffNotificationWorkerStatus($pdo)['queue']['sent']);
    }

    public function testReadIsPersonalAndDoesNotResolveSource(): void
    {
        $pdo = $this->database();
        $id = $this->submit($pdo);
        \staffNotificationSync($pdo);
        $notice = \staffNotificationInbox($pdo, 1)['items'][0];
        \staffNotificationRead($pdo, 1, (int)$notice['id'], true);
        self::assertSame(0, \staffNotificationInbox($pdo, 1)['unread']);
        self::assertSame(1, \staffNotificationInbox($pdo, 2)['unread']);
        self::assertSame('pending', $pdo->query('SELECT status FROM account_person_claim_requests WHERE id=' . $id)->fetchColumn());
        \staffNotificationRead($pdo, 1, (int)$notice['id'], false);
        self::assertSame(1, \staffNotificationInbox($pdo, 1)['unread']);
        $this->expectException(\DomainException::class);
        \staffNotificationRead($pdo, 2, (int)$notice['id'], true);
    }

    public function testResolvedTaskDisappearsFromUnreadForEveryoneAndCancelsStaleMail(): void
    {
        $pdo = $this->database();
        $id = $this->submit($pdo);
        \staffNotificationSync($pdo);
        \accountPersonClaimReject($pdo, $id, 1, 'LOCALHOST ověření');
        self::assertSame(0, \staffNotificationInbox($pdo, 1)['unread']);
        self::assertSame(0, \staffNotificationInbox($pdo, 2)['unread']);
        self::assertSame(0, (int)\staffNotificationInbox($pdo, 2)['items'][0]['actionable']);
        self::assertSame('cancelled', \clubEventNotificationProcessOne($pdo, static function () {
            self::fail('Resolved task must not send.');
        }));
        self::assertSame('cancelled', \clubEventNotificationProcessOne($pdo, static function () {
            self::fail('Resolved task must not send.');
        }));
        self::assertSame(0, \staffNotificationSync($pdo)['emails']);
    }

    public function testRevokedRoleHiddenAndRevokedOrChangedRecipientNeverReceivesMail(): void
    {
        $pdo = $this->database();
        $this->submit($pdo);
        \staffNotificationSync($pdo);
        $notice = \staffNotificationInbox($pdo, 1)['items'][0];
        $pdo->exec("DELETE FROM staff_user_positions WHERE trainer_id=1; UPDATE treneri SET email='changed@example.test' WHERE id=2");
        self::assertSame([], \staffNotificationInbox($pdo, 1)['items']);
        self::assertSame('cancelled', \clubEventNotificationProcessOne($pdo, static function () {
            self::fail('Revoked recipient.');
        }));
        self::assertSame('cancelled', \clubEventNotificationProcessOne($pdo, static function () {
            self::fail('Changed recipient.');
        }));
        $this->expectException(\DomainException::class);
        \staffNotificationGet($pdo, 1, (int)$notice['id']);
    }

    public function testFallbackAndLaterAssignedRegistrarAndInvalidEmailRecovery(): void
    {
        $pdo = $this->database();
        $id = $this->submit($pdo);
        $pdo->prepare("UPDATE account_person_claim_requests SET request_kind='athlete_registration' WHERE id=?")->execute([$id]);
        $pdo->exec("DELETE FROM staff_user_positions WHERE position_code='registrar'");
        $pdo->exec("UPDATE treneri SET jmeno='' WHERE id=3");
        self::assertSame(1, \staffNotificationSync($pdo)['emails']);
        self::assertSame(1, \staffNotificationInbox($pdo, 3)['unread']);
        $mail = $pdo->query('SELECT * FROM club_event_notifications')->fetch();
        self::assertSame('super@example.test', $mail['recipient_email']);
        self::assertStringContainsString('Žádost o registraci sportovce #' . $id, $mail['subject_plain']);
        self::assertStringContainsString('Žádost o registraci sportovce', $mail['body_plain']);
        self::assertStringContainsString('Pracovní účet: #3', $mail['body_plain']);
        self::assertStringContainsString('superadministrátor', $mail['body_plain']);
        self::assertStringContainsString('Účet žadatele: #41', $mail['body_plain']);
        $sentBody = '';
        self::assertTrue(\clubEventNotificationProcessOne($pdo, static function ($email, $subject, $body) use (&$sentBody): bool {
            $sentBody = $body;
            return true;
        }));
        self::assertStringContainsString('Žadatel: Jana Marie Žadatelová', $sentBody);
        self::assertStringContainsString('Sportovec uvedený v žádosti: Petr Jan Sportovec', $sentBody);
        $pdo->exec("INSERT INTO staff_user_positions VALUES(1,'registrar'); UPDATE treneri SET technical_email=1 WHERE id=1");
        $result = \staffNotificationSync($pdo);
        self::assertSame(1, $result['recipients']);
        self::assertSame(1, $result['invalid_email']);
        self::assertSame(1, \staffNotificationInbox($pdo, 1)['unread']);
        $pdo->exec('UPDATE treneri SET technical_email=0 WHERE id=1');
        self::assertSame(1, \staffNotificationSync($pdo)['emails']);
        self::assertSame(0, \staffNotificationSync($pdo)['emails']);
    }

    public function testUnassignedEventsRemainRecoverableAndOldPendingRequestsAreIncluded(): void
    {
        $pdo = $this->database();
        $this->submit($pdo);
        $pdo->exec('DELETE FROM staff_notification_events; DELETE FROM staff_superadmins; DELETE FROM staff_user_positions');
        $result = \staffNotificationSync($pdo);
        self::assertSame(1, $result['events']);
        self::assertSame(1, $result['without_recipient']);
        $pdo->exec('INSERT INTO staff_superadmins VALUES(3)');
        self::assertSame(1, \staffNotificationSync($pdo)['emails']);
    }

    public function testOutboxFailureRollsBackRecipientAndCanRetry(): void
    {
        $pdo = $this->database();
        $this->submit($pdo);
        $pdo->exec("CREATE TRIGGER reject_mail BEFORE INSERT ON club_event_notifications BEGIN SELECT RAISE(ABORT,'simulated failure'); END");
        try {
            \staffNotificationSync($pdo);
            self::fail('Outbox failure must propagate.');
        } catch (\PDOException) {
            self::assertSame(0, (int)$pdo->query('SELECT COUNT(*) FROM staff_notifications')->fetchColumn());
        }
        $pdo->exec('DROP TRIGGER reject_mail');
        self::assertSame(2, \staffNotificationSync($pdo)['emails']);
    }

    public function testInboxPaginationAndSpecificClaimOutsideFirstPage(): void
    {
        $pdo = $this->database();
        $pdo->beginTransaction();
        for ($i = 1; $i <= 205; $i++) {
            $pdo->exec('INSERT INTO account_person_claim_requests'
                . '(id,account_id,requested_role,claimed_jmeno,claimed_prijmeni,claimed_narozeni,requester_message) '
                . "VALUES($i,41,'guardian','LOCALHOST','NEPLATIT','2014-01-01','')");
            \staffNotificationRecord($pdo, 'person_claim', $i);
        }
        $pdo->commit();
        \staffNotificationSync($pdo);
        $first = \staffNotificationInbox($pdo, 1);
        self::assertSame(205, $first['unread']);
        self::assertCount(25, $first['items']);
        self::assertTrue($first['has_next']);
        self::assertCount(5, \staffNotificationInbox($pdo, 1, false, 9)['items']);
        self::assertSame(205, (int)\accountPersonClaimListForAdmin($pdo, 200, 205)[0]['id']);
    }
}
