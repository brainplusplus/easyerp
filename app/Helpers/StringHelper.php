<?php

namespace App\Helpers;

use ByJG\JinjaPhp\Template;
use ByJG\JinjaPhp\Undefined\DebugUndefined;
use Ramsey\Uuid\Uuid;

class StringHelper
{

    public static function GenerateUUIDFromNamespaceAndString($namespace, $string)
    {
        if (!Uuid::isValid($namespace)) {
            $namespace = self::GenerateUUIDFromString($namespace);
        }
        return Uuid::uuid5($namespace, $string)->toString();
    }

    public static function GenerateUUIDFromString($string)
    {
        return Uuid::uuid5(Uuid::NAMESPACE_OID, $string)->toString();
    }

    public static function GenerateUUIDFromString2($string)
    {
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

    public static function coalesceEmpty($value, $default)
    {
        return ($value === null || empty($value)) ? $default : $value;
    }

    public static function IsValidUUID($uuid)
    {
        return Uuid::isValid($uuid);
    }

    public static function IsValidUUID2($uuid)
    {
        // Ekspresi reguler untuk memeriksa format UUID
        $regex = '/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/';

        // Periksa apakah string sesuai dengan pola UUID
        return preg_match($regex, $uuid) === 1;
    }

    public static function renderStringTemplate($templateString, $data)
    {
//        $template = new Template($templateString);
//        $template->withUndefined(new DebugUndefined());  // Default is StrictUndefined
//        return $template->render($data);

        $loader = new \Twig\Loader\ArrayLoader([
            'index' => $templateString,
        ]);
        $twig = new \Twig\Environment($loader);
        $function = new \Twig\TwigFunction('get_field', function ($add_fields, $key, $property) {
            if(!$add_fields) return null;
            $filtered = array_values(array_filter($add_fields, fn($field) => ($field['key'] ?? null) === $key));
            return $filtered[0][$property] ?? null;
        });
        $function = new \Twig\TwigFunction('get_json_array_value', function ($json_array_string, $key) {
            if(!$json_array_string) return null;
            $json_array = json_decode($json_array_string, true);
            return $json_array[$key] ?? null;
        });
        $twig->addFunction($function);

        return $twig->render('index', $data);
    }
}
