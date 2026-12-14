<?php

namespace App\Core;

use DateTimeImmutable;

// Pomocné funkce pro zobrazení jídel – sdílí je stránky Jídla, Jídlo a okno „Přidat jídlo do menu“.
class JidloHelper {
    // typy jídel: hodnota v DB => popisek ('' = filtr „vše“)
    const TYPY = [
        ''        => 'Vše',
        's masem' => '🍖 S masem',
        'bezmasé' => '🥦 Bezmasé',
        'sladké'  => '🍰 Sladké',
    ];

    const SLOZKA_FOTEK = __DIR__ . '/../public/data/jidla/';

    // pastelová barva štítku podle typu jídla
    public static function barvaTypu($typ) {
        return match ($typ) {
            's masem' => 'bg-peach',
            'bezmasé' => 'bg-mint',
            'sladké'  => 'bg-rose',
            default   => 'bg-lavender',
        };
    }

    // URL fotky jídla, nebo výchozí obrázek, když fotka chybí
    public static function fotka($img) {
        $img = basename($img ?? '');
        return ($img !== '' && is_file(self::SLOZKA_FOTEK . $img)) ? "/data/jidla/$img" : '/data/jidla/default.png';
    }

    // "1, 3,7" → ['1', '3', '7']
    public static function alergeny($text) {
        return array_filter(array_map('trim', explode(',', $text ?? '')));
    }

    /**
     * Text o tom, kdy se jídlo naposledy vařilo vzhledem ke dni $vzhledemK (Y-m-d).
     * Vrací ['text' => '…', 'nedavno' => true, když to bylo do týdne].
     */
    public static function naposledy($naposledy, $vzhledemK) {
        if (!$naposledy) {
            return ['text' => '✨ Ještě se nevařilo', 'nedavno' => false];
        }

        $kdy = new DateTimeImmutable($naposledy);
        $dni = $kdy->diff(new DateTimeImmutable($vzhledemK))->days;
        $nedavno = $dni <= 7;

        $text = ($nedavno ? '⚠️ ' : '') . 'Naposledy ' . $kdy->format('j. n.')
              . ' (před ' . $dni . ' ' . ($dni == 1 ? 'dnem' : 'dny') . ')';

        return ['text' => $text, 'nedavno' => $nedavno];
    }
}
