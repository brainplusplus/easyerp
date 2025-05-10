<?php

namespace App\Traits\Resources;

use Illuminate\Support\Str;

trait GeneratesCleanModelLabel
{
    public static function getModelLabel(): string
    {
        return static::generateCleanLabel(static::$model);
    }

    public static function getPluralModelLabel(): string
    {
        return str(static::getModelLabel())->plural();
    }

    public static function getNavigationLabel(): string
    {
        return property_exists(static::class, 'navigationLabel') && static::$navigationLabel
            ? static::$navigationLabel
            : static::getPluralModelLabel();
    }

//    public static function getNavigationGroup(): ?string
//    {
//        return property_exists(static::class, 'navigationGroup') && static::$navigationGroup
//            ? static::$navigationGroup
//            : static::extractPrefixGroup(static::class);
//    }

    protected static function generateCleanLabel(string $className): string
    {
        $baseName = class_basename($className);
        $snakeName = Str::snake($baseName);
        $withoutPrefixName = preg_replace('/^[a-z]+_/', '', $snakeName);
        $pascalName = Str::studly($withoutPrefixName);
        $cleanName = trim(preg_replace('/(?<!^)[A-Z]/', ' $0', $pascalName));
        return $cleanName;
    }

    protected static function extractPrefixGroup(string $className): ?string
    {
        $baseName = class_basename($className);

        if (preg_match('/^([A-Z]+)(?=[A-Z][a-z])/', $baseName, $matches)) {
            return strtoupper($matches[1]);
        }

        return null;
    }
}
