<?php

namespace App\Traits;

use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompanySequenceNumber;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

trait HasJsonColumns
{
    use HasMetadataColumns;
    use HasCompanyId;

    protected static array $jsonColumns = [];

    protected array $excludeJsonSuffixs = ['_row', '_rows', 'created_name', 'updated_name', 'deleted_name'];

    protected array $_includeJsonSuffixs = []; // add suffixs

    public function getIncludeJsonSuffixs(): array
    {
        return $this->_includeJsonSuffixs;
    }

    public static function getJsonColumns(): array
    {
        if (!empty(self::$jsonColumns)) {
            return self::$jsonColumns;
        }

        $metadata = self::getMetadataColumns();
//        dd($metadata);
        $driver = self::getDriverName();

        $allowedTypes = match ($driver) {
            'mysql' => ['json'],
            'pgsql' => ['json', 'jsonb'],
            default => [],
        };

        self::$jsonColumns = collect($metadata)
            ->filter(fn($meta) => in_array($meta['type'], $allowedTypes))
            ->keys()
            ->toArray();

        return self::$jsonColumns;
    }

    public function castJsonColumnsAsString(): void
    {
        foreach (self::getJsonColumns() as $column) {
            if (!array_key_exists($column, $this->attributes)) {
                continue;
            }

            $value = $this->attributes[$column];

            if (!is_null($value) && !is_string($value)) {
                $this->attributes[$column] = json_encode($value, JSON_UNESCAPED_UNICODE);
            }
            if ($value == "null") {
                $this->attributes[$column] = null;
            }
        }
//        dd($this->attributes);
    }

    public function cleanUnknownAttributes(): void
    {
        $metadataColumns = array_keys(static::getMetadataColumns());

        foreach (array_keys($this->attributes) as $key) {
            if (!in_array($key, $metadataColumns)) {
                unset($this->attributes[$key]);
            }
        }
    }

    public function beforeSavingHasJsonColumns()
    {

    }

    public function afterSavingHasJsonColumns()
    {

    }

    public function toArrayJson()
    {
        $data = $this->toArray();

        $jsonSuffixs = array_diff($this->excludeJsonSuffixs, $this->getIncludeJsonSuffixs());

        foreach ($data as $key => $value) {
            if (Str::endsWith($key, $jsonSuffixs)) {
                unset($data[$key]);
            }
        }

        return $data;
    }

    protected static function bootHasJsonColumns(): void
    {
        static::creating(function (Model $model) {
            $model->setSequenceNumber();
            if ($model->getAttribute('company_id') == null) {
                $company = TenancyHelper::getCurrentCompany();
                $model->setAttribute('company_id', $company->id);
                $model->setAttribute('company_row', json_encode($company->toArrayJson()));
            }

            if (Auth::check()) {
                $user = Auth::user();
                $model->setAttribute('created_by', $user->id);
                $model->setAttribute('created_name', "{$user->name} ({$user->email})");
            }
            $model->beforeSavingHasJsonColumns();
            $model->cleanUnknownAttributes();
            $model->castJsonColumnsAsString();
            $model->afterSavingHasJsonColumns();
        });

        static::updating(function (Model $model) {
            //add company
            if ($model->getAttribute('company_id') == null) {
                $company = TenancyHelper::getCurrentCompany();
                $model->setAttribute('company_id', $company->id);
                $model->setAttribute('company_row', json_encode($company->toArrayJson()));
            }

            if (Auth::check()) {
                $user = Auth::user();
                $model->setAttribute('updated_by',  $user->id);
                $model->setAttribute('updated_name',  "{$user->name} ({$user->email})");
            }
            $model->beforeSavingHasJsonColumns();
            $model->cleanUnknownAttributes();
            $model->castJsonColumnsAsString();
            $model->afterSavingHasJsonColumns();
        });
        static::updated(function ($model) {
            self::triggerJsonColumns($model);
        });

        static::deleting(function ($model) {
            // Pastikan ini bukan force delete
            if (! $model->isForceDeleting()) {
                if (Auth::check()) {
                    $user = Auth::user();
                    // Set field, biarkan Laravel menyimpannya saat SoftDeletes dijalankan
                    $model->setAttribute('deleted_by', $user->id);
                    $model->setAttribute('delete_name', "{$user->name} ({$user->email})");
                }
            }
        });
//
//        static::restoring(function ($model) {
//            $model->setAttribute('deleted_by', null);
//            $model->setAttribute('delete_name', null);
//        });
    }

    protected static $companySequenceNumber = null;

    public static function getCompanySequenceNumber()
    {
        if (self::$companySequenceNumber) return self::$companySequenceNumber;
        $company = TenancyHelper::getCurrentCompany();
        $tableName = (new static)->getTable();
        self::$companySequenceNumber = ResCompanySequenceNumber::where('company_id', $company->id)
            ->where('table_name', $tableName)
            ->where('is_default', true)
            ->where('is_active', true)
            ->first();
        return self::$companySequenceNumber;
    }

    public function setSequenceNumber()
    {
        $companySequenceNumber = static::getCompanySequenceNumber();
        if ($companySequenceNumber) {
            if (isset($this->attributes[$companySequenceNumber->field_name])) return;
            $company = TenancyHelper::getCurrentCompany();
            $this->attributes[$companySequenceNumber->field_name] = ResCompanySequenceNumber::getNextNumber($company->id, $companySequenceNumber->code, $this->toArray());
        }
    }


    protected static function triggerJsonColumns($model)
    {

        $sourceTable = $model->getTable();

        $triggers = DB::table('ir_trigger_json_columns')
            ->where('is_active', true)
            ->where('source_table', $sourceTable)
            ->get();

//        dd($triggers);

        foreach ($triggers as $trigger) {
            $jsonData = match ($trigger->json_type) {
                'minimal' => $model->toArrayJson(),
                'full' => $model->toArray(),
                default => $model->toArray(), // fallback to full
            };
            $sourceId = $model->{$trigger->source_field_id};

            if ($trigger->destination_field_type === 'single') {
                // JSON object
                $jsonValue = json_encode($jsonData);
                DB::table($trigger->destination_table)
                    ->where($trigger->destination_field_target . "->{$trigger->source_field_id}", $sourceId)
                    ->update([
                        $trigger->destination_field_target => DB::raw("'" . addslashes($jsonValue) . "'")
                    ]);
            } elseif ($trigger->destination_field_type === 'array') {
                // JSON array — update element matching id
                $destField = $trigger->destination_field_target;
                $jsonValue = json_encode($jsonData);

                if (DB::getDriverName() === 'pgsql') {
                    // PostgreSQL - menggunakan jsonb_set untuk mengganti elemen yang cocok
                    $query = "
                        UPDATE {$trigger->destination_table}
                        SET {$destField} = (
                            SELECT jsonb_agg(
                                CASE
                                    WHEN value->>'{$trigger->source_field_id}' = ? THEN ?
                                    ELSE value
                                END
                            )
                            FROM jsonb_array_elements({$destField}) AS value
                        )
                        WHERE {$destField} @> ?
                    ";
                    $params = [$sourceId, $jsonValue, json_encode([["{$trigger->source_field_id}" => $sourceId]])];
//                    DB::statement($query, $params);

                    // Ganti ? dengan '%s' untuk dummy debug
                    $finalQuery = str_replace('?', "'%s'", $query);

// Masukkan parameter mentah (tidak di-escape pakai addslashes / htmlspecialchars)
                    $finalQuery = vsprintf($finalQuery, $params);
                    $finalQuery = trim(preg_replace('/\s+/', ' ', $finalQuery));
                    DB::statement($finalQuery);
//                    dd($finalQuery);
                } else {
                    // MySQL - lebih rumit karena tidak bisa manipulasi array json langsung, lakukan replace via JSON_REPLACE
                    $rows = DB::table($trigger->destination_table)
                        ->whereRaw("JSON_CONTAINS({$destField}, JSON_OBJECT('{$trigger->source_field_id}', ?))", [$sourceId])
                        ->get(["{$trigger->source_field_id}", $destField]);

                    foreach ($rows as $row) {
                        $array = json_decode($row->{$destField}, true);
                        foreach ($array as &$item) {
                            if (($item["{$trigger->source_field_id}"] ?? null) === $sourceId) {
                                $item = $jsonData;
                            }
                        }
                        DB::table($trigger->destination_table)
                            ->where("{$trigger->source_field_id}", $row->id)
                            ->update([$destField => json_encode($array)]);
                    }
                }
            }
        }
    }
}
