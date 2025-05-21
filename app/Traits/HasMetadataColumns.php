<?php

namespace App\Traits;

use App\Helpers\SqlHelper;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\Schema\Column;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait HasMetadataColumns
{
    protected static array $metadataColumns = [];

    public static function getDriverName(): string
    {
        return SqlHelper::getDriverName();
    }

    public static function getMetadataColumns(): array
    {
        if (!empty(self::$metadataColumns)) {
            return self::$metadataColumns;
        }

        self::$metadataColumns = SqlHelper::getMetadataColumns((new static)->getTable());

        return self::$metadataColumns;
    }
}
