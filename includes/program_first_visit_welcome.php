<?php

declare(strict_types=1);

require_once __DIR__ . '/app_url.php';

function firstVisitWelcomeMessage(): string
{
    return "Vítejte v kroužku KOVO Praha!\n"
        . "Před prvním tréninkem si v rodinném účtu otevřete kartu První návštěva. "
        . "Najdete v ní termín, místo srazu, co si vzít s sebou a kontakt na skupinu. "
        . "Pokud klub některý údaj ještě upřesňuje, doplní ho přímo na kartu.\n\n"
        . "Kartu můžete kdykoli znovu otevřít přes Můj účet → První návštěva.\n"
        . appUrl('booking/prihlaseni.php?redirect=' . rawurlencode('moje_programy.php#prvni-navsteva'));
}
