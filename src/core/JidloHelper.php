<?php

namespace App\Core;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Pomocné funkce pro zobrazení jídel – sdílí je stránka Jídla i okno „Přidat jídlo do menu“.
 */
class JidloHelper {
    /** Typy jídel pro filtr: hodnota v DB => popisek tlačítka ('' = vše) */
    const TYPY = [
        ''        => 'Vše',
        's masem' => '🍖 S masem',
        'bezmasé' => '🥦 Bezmasé',
        'sladké'  => '🍰 Sladké',
    ];

    /** Pastelová barva štítku podle typu jídla */
    public static function barvaTypu($typ) {
        return match ($typ) {
            's masem' => 'bg-peach',
            'bezmasé' => 'bg-mint',
            'sladké'  => 'bg-rose',
            default   => 'bg-lavender',
        };
    }

    /**
     * Text o tom, kdy se jídlo naposledy vařilo.
     *
     * @param string|null $naposledy  datum Y-m-d (null = ještě nikdy)
     * @param string      $vzhledemK  datum Y-m-d, ke kterému se počítá „před X dny“
     * @return array ['text' => '…', 'nedavno' => true, když to bylo do týdne]
     */
    public static function naposledy($naposledy, $vzhledemK) {
        if (!$naposledy) {
            return ['text' => '✨ Ještě se nevařilo', 'nedavno' => false];
        }

        $tz = new DateTimeZone('Europe/Prague');
        $kdy = new DateTimeImmutable($naposledy, $tz);
        $dni = (int) $kdy->diff(new DateTimeImmutable($vzhledemK, $tz))->days;
        $nedavno = $dni <= 7;

        $text = ($nedavno ? '⚠️ ' : '') . 'Naposledy ' . $kdy->format('j. n.')
              . ' (před ' . $dni . ' ' . ($dni == 1 ? 'dnem' : 'dny') . ')';

        return ['text' => $text, 'nedavno' => $nedavno];
    }
}

?>
