<?php

/**
 * Created by PhpStorm.
 * User: gchavanne
 * Date: 13/11/2017
 * Time: 12:19
 */

namespace App\Utils;

class Str
{
    public static function wdRemoveAccents($str, $charset = 'utf-8')
    {
        $str = htmlentities($str, ENT_NOQUOTES, $charset);

        $str = preg_replace('#&([A-za-z])(?:acute|cedil|caron|circ|grave|orn|ring|slash|th|tilde|uml);#', '\1', $str);
        $str = preg_replace('#&([A-za-z]{2})(?:lig);#', '\1', $str); // pour les ligatures e.g. '&oelig;'
        $str = preg_replace('#&[^;]+;#', '', $str); // supprime les autres caractères
        $str = str_replace('-', ' ', $str); // supprime le '-'

        return $str;
    }

    public static function wdRemoveAccentsStrict($str, $charset = 'utf-8')
    {
        if (!mb_detect_encoding($str, $charset, true)) {
            $str = htmlentities(mb_convert_encoding($str, $charset, "Windows-1252"), ENT_NOQUOTES, $charset);
        } else {
            $str = htmlentities($str, ENT_NOQUOTES, $charset);
        }

        $str = preg_replace('#&([A-za-z])(?:acute|cedil|caron|circ|grave|orn|ring|slash|th|tilde|uml);#', '\1', $str);
        $str = preg_replace('#&([A-za-z]{2})(?:lig);#', '\1', $str); // pour les ligatures e.g. '&oelig;'

        return $str;
    }

    public static function wdRemoveSpecialChar($str, $specials = [])
    {
        $pattern = '|[^A-Za-z0-9';

        foreach ($specials as $special) {
            if (in_array($special, ["'", '-', '.', ' ', '(', ')', '[', ']'])) {
                $pattern .= '\\' . $special;
            } else {
                $pattern .= $special;
            }
        }
        $pattern .= ' ]|';

        return preg_replace($pattern, '', $str); // Removes special chars.
    }

    public static function clean($str, $specials = [])
    {
        $str = Str::wdRemoveAccentsStrict($str);
        $str = Str::wdRemoveSpecialChar($str, $specials);
        $str = mb_strtoupper($str, 'UTF-8');
        $str = trim($str);

        return $str;
    }
}
