<?php

namespace App\Helpers;

class SqlHelper
{
    /*
     * example input : {{s.nama}} ({{s.code}}s)
     * example output : CONCAT(s.nama, ' (', s.code, 's)')
     */
    public static function formatToConcatSql(string $template): string
    {
        preg_match_all('/{{(.*?)}}|([^{}]+)/', $template, $matches, PREG_SET_ORDER);

        $parts = [];

        foreach ($matches as $match) {
            if (!empty($match[1])) {
                // Bagian {{field}}, ambil field-nya langsung
                $parts[] = trim($match[1]);
            } elseif (!empty($match[2])) {
                // Bagian literal, bungkus dengan kutip
                $literal = str_replace("'", "\\'", $match[2]);
                $parts[] = "'{$literal}'";
            }
        }

        return 'CONCAT(' . implode(', ', $parts) . ')';
    }
}
