<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class TrainingCalendarWiringTest extends TestCase
{
    public function testVenueCalendarsUseSharedDeduplicatedPlansAndRecordedBadge(): void
    {
        $root = dirname(__DIR__, 2);
        $daily = (string)file_get_contents($root . '/ajax_denny_rozvrh.php');
        $capacity = (string)file_get_contents($root . '/ajax_dostupnost_sportovist.php');
        self::assertStringContainsString("canAccess('kalendar_sportovist')", $daily);
        self::assertStringContainsString("canAccess('rezervace_sportovist')", $capacity);
        self::assertLessThan(strpos($daily, '$treneri = $pdo->query'), strpos($daily, "canAccess('kalendar_sportovist')"));
        self::assertLessThan(strpos($capacity, '$stMax = $pdo->prepare'), strpos($capacity, "canAccess('rezervace_sportovist')"));
        foreach (['kalendar_sportovist.php', 'ajax_denny_rozvrh.php'] as $file) {
            $source = (string)file_get_contents($root . '/' . $file);
            self::assertStringContainsString('venueCalendarUnreservedPlans', $source);
            self::assertStringContainsString('Zaevidováno', $source);
            self::assertStringContainsString('edit_trenink.php?id=', $source);
        }
        $service = (string)file_get_contents($root . '/includes/venue_calendar.php');
        self::assertStringContainsString("pt.stav IN ('planovany','evidovany')", $service);
        self::assertStringContainsString('vr.trenink_id=pt.trenink_id', $service);
    }

    public function testPlanPrefillsExpandedReservationAndSaveLinksIt(): void
    {
        $root = dirname(__DIR__, 2);
        $form = (string)file_get_contents($root . '/formular.php');
        self::assertStringContainsString("'sportoviste_id'", $form);
        self::assertStringContainsString("'cas_od'", $form);
        self::assertStringContainsString("'cas_do'", $form);
        self::assertStringContainsString("\$reservationFromPlan ? 'show'", $form);
        self::assertStringContainsString('planovane_treninky_podskupiny', $form);
        self::assertStringContainsString('trainingRosterBridgePlanTeamIds', $form);
        self::assertStringContainsString('rosterTargetSelectorHtml', $form);
        self::assertStringContainsString('roster-target-selector.js', $form);

        $save = (string)file_get_contents($root . '/ulozit_trenink.php');
        self::assertStringContainsString('venueCalendarCreateTrainingReservation', $save);
        self::assertStringContainsString('trainingSubmissionFormUrl($submissionKey, $_POST)', $save);
    }

    public function testGroupOnlyCalendarAndWeekCopyVisibilityAreWired(): void
    {
        $root = dirname(__DIR__, 2);
        $calendar = (string)file_get_contents($root . '/prehled_treninku_skupiny_kalendar.php');
        self::assertStringContainsString('JOIN trenink_skupina ts', $calendar);
        self::assertStringContainsString('trainingRosterBridgeFilterTrainingRows', $calendar);

        $planner = (string)file_get_contents($root . '/planovac.php');
        self::assertStringContainsString('popis, je_verejny, stav', $planner);
        self::assertStringContainsString("(int)\$zp['je_verejny']", $planner);
        self::assertStringContainsString('trainingRosterBridgePlanTeamIds', $planner);
    }
}
