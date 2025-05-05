<?php

namespace App\Helpers;

class StringHelper
{
    public static function GenerateUUIDFromString($string) {
        // Hash the string using SHA-1
        $hash = sha1($string);

        // Convert the hash to a UUID format
        $uuid = sprintf(
            '%08s-%04s-%04s-%04s-%12s',
            substr($hash, 0, 8),
            substr($hash, 8, 4),
            substr($hash, 12, 4),
            substr($hash, 16, 4),
            substr($hash, 20, 12)
        );

        return $uuid;
    }

    public static function coalesceEmpty($value, $default) {
        return ($value === null || empty($value)) ? $default : $value;
    }

    function IsValidUUID($uuid) {
        // Ekspresi reguler untuk memeriksa format UUID
        $regex = '/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/';

        // Periksa apakah string sesuai dengan pola UUID
        return preg_match($regex, $uuid) === 1;
    }

}
