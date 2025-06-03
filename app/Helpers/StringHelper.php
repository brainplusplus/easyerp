<?php

namespace App\Helpers;

use Ramsey\Uuid\Uuid;

class StringHelper
{

    public static function GenerateUUIDFromNamespaceAndString($namespace, $string) {
        if(!Uuid::isValid($namespace)) {
            $namespace = self::GenerateUUIDFromString($namespace);
        }
        return Uuid::uuid5($namespace, $string)->toString();
    }

    public static function GenerateUUIDFromString($string) {
        return Uuid::uuid5(Uuid::NAMESPACE_OID, $string)->toString();
    }

    public static function GenerateUUIDFromString2($string) {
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

    public static function IsValidUUID($uuid)
    {
        return Uuid::isValid($uuid);
    }
    public static function IsValidUUID2($uuid) {
        // Ekspresi reguler untuk memeriksa format UUID
        $regex = '/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/';

        // Periksa apakah string sesuai dengan pola UUID
        return preg_match($regex, $uuid) === 1;
    }

}
