<?php

namespace App\Helpers;

use Doctrine\DBAL\Schema\Column;
use Illuminate\Support\Facades\DB;

class SqlHelper
{
    /*
     * example input : {{s.nama}} ({{s.code}}s)
     * example output : CONCAT(s.nama, ' (', s.code, 's)')
     */
    /*
    * Convert a template like: "{{s.nama}} ({{s.code}}s)"
    * into a SQL CONCAT expression:
    *   - MySQL: CONCAT(IFNULL(s.nama, ''), ' (', IFNULL(s.code, ''), 's)')
    *   - PostgreSQL: CONCAT(COALESCE(s.nama, ''), ' (', COALESCE(s.code, ''), 's'))
    */
    public static function formatToConcatSql(string $template, string $driver = ''): string
    {
        if($driver === '') {
            $driver = self::getDriverName();
        }
        preg_match_all('/{{(.*?)}}|([^{}]+)/', $template, $matches, PREG_SET_ORDER);

        $parts = [];

        foreach ($matches as $match) {
            if (!empty($match[1])) {
                // Field bagian: {{s.nama}}
                $field = trim($match[1]);

                if ($driver === 'pgsql' || $driver === 'postgres' || $driver === 'postgresql') {
                    $parts[] = "COALESCE({$field}, '')";
                } else {
                    // Default MySQL
                    $parts[] = "IFNULL({$field}, '')";
                }
            } elseif (!empty($match[2])) {
                // Literal bagian
                $literal = str_replace("'", "\\'", $match[2]); // escape '
                $parts[] = "'{$literal}'";
            }
        }

        return 'CONCAT(' . implode(', ', $parts) . ')';
    }

    public static function getMetadataColumns(string $table): array
    {
        try {
            $columns = [];
            $driver = self::getDriverName();
            if ($driver === 'mysql') {
                $columns = DB::select("
                SELECT
                    COLUMN_NAME as name,
                    DATA_TYPE as type,
                    COLUMN_DEFAULT as default,
                    IS_NULLABLE as nullable,
                    CHARACTER_MAXIMUM_LENGTH as length,
                    NUMERIC_PRECISION as precision,
                    NUMERIC_SCALE as scale,
                    EXTRA like '%auto_increment%' as autoincrement,
                    COLUMN_TYPE LIKE '%unsigned%' as unsigned
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = ?
                AND TABLE_NAME = ?
            ", [config("database.connections.mysql.database"), $table]);
            }

            if ($driver === 'pgsql') {
                $columns = DB::select("
                SELECT
                    COLUMN_NAME as name,
                    DATA_TYPE as type,
                    COLUMN_DEFAULT as default,
                    IS_NULLABLE = 'YES' as nullable,
                    CHARACTER_MAXIMUM_LENGTH as length,
                    NUMERIC_PRECISION as precision,
                    NUMERIC_SCALE as scale,
                    is_identity = 'YES' as autoincrement,
                    false as unsigned
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_NAME = ?
            ", [$table]);
            }

            return collect($columns)
                ->mapWithKeys(function ($col) {
                    return [
                        $col->name => [
                            'type' => self::normalizeType($col->type),
                            'default' => $col->default,
                            'nullable' => (bool)$col->nullable,
                            'length' => $col->length,
                            'precision' => $col->precision,
                            'scale' => $col->scale,
                            'autoincrement' => (bool)$col->autoincrement,
                            'unsigned' => (bool)$col->unsigned,
                            'options' => []
                        ]
                    ];
                })->toArray();
        } catch (\Exception $e) {
            dd($e);
            return [];
        }
    }

    protected static $driverName;
    public static function getDriverName()
    {
        if(empty(self::$driverName)) {
            self::$driverName = DB::getDriverName();
        }
        return self::$driverName;
    }
    private static function normalizeType(string $type): string
    {
        $type = strtolower($type);

        return match (true) {
            // Integer types
            str_contains($type, 'int') && !str_contains($type, 'interval') => 'integer',

            // Boolean types
            str_contains($type, 'bool') || (self::isMySqlBoolean($type)) => 'boolean',

            // Floating point
            in_array($type, ['float', 'double', 'real']) => 'float',

            // Decimal/Numeric
            in_array($type, ['decimal', 'numeric']) => 'decimal',

            // String types
            in_array($type, ['char', 'varchar', 'text', 'string', 'bpchar']) => 'string',

            // Date/Time
            in_array($type, ['date', 'year']) => 'date',
            in_array($type, ['datetime', 'timestamp']) => 'datetime',
            $type === 'time' => 'time',

            // JSON
            in_array($type, ['json', 'jsonb']) => 'json',

            // Binary
            in_array($type, ['blob', 'binary', 'bytea', 'longblob', 'tinyblob']) => 'binary',

            // Special cases
            $type === 'enum' => 'enum',
            $type === 'set' => 'set',

            default => $type
        };
    }

    private static function isMySqlBoolean(string $type): bool
    {
        return self::getDriverName() === 'mysql' &&
            preg_match('/tinyint\(1\)/', $type);
    }

}
