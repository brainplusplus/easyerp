<?php

namespace App\Traits\Helpers\Filament\Forms\Components;

use App\Helpers\SqlHelper;
use App\Filament\Forms\Components\Hidden;
use App\Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait HasFormSelectGenerators
{
    public static function generateSelectForms(
        $field = "", $label = "",
        $model = Model::class | Builder::class, $model_label = "",
        $model_label_formula = "", $is_required = false,
        $defaultValue = null,
        \Closure $addWhere = null,
        \Closure $callbackAfterStateUpdated = null,
        \Closure $callbackAfterStateHydrated = null,
        $driver = "",
        $pkField = "id", $limit = 20,
        $jsonType = 'minimal',
        \Closure $callbackSelect = null,
    )
    {
        $type = "single";
        return self::generateSelectDataForms(
            $field, $label,
            $model, $model_label,
            $model_label_formula, $is_required,
            $defaultValue,
            $addWhere,
            $callbackAfterStateUpdated,
            $callbackAfterStateHydrated,
            $driver,
            $pkField, $limit,
            $type,
            $jsonType,
            $callbackSelect
        );

    }

    public static function generateSelectJsonForms(
        $field = "", $label = "",
        $model = Model::class | Builder::class, $model_label = "",
        $model_label_formula = "", $is_required = false,
        $defaultValue = null,
        \Closure $addWhere = null,
        \Closure $callbackAfterStateUpdated = null,
        \Closure $callbackAfterStateHydrated = null,
        $driver = "",
        $pkField = "id", $limit = 20,
        $jsonType = 'minimal',
        \Closure $callbackSelect = null,
    )
    {
        $type = "row";
        return self::generateSelectDataForms(
            $field, $label,
            $model, $model_label,
            $model_label_formula, $is_required,
            $defaultValue,
            $addWhere,
            $callbackAfterStateUpdated,
            $callbackAfterStateHydrated,
            $driver,
            $pkField, $limit,
            $type,
            $jsonType,
            $callbackSelect,
        );

    }

    public static function generateSelectJsonArrayForms(
        $field = "", $label = "",
        $model = Model::class | Builder::class, $model_label = "",
        $model_label_formula = "", $is_required = false,
        $defaultValue = null,
        \Closure $addWhere = null,
        \Closure $callbackAfterStateUpdated = null,
        \Closure $callbackAfterStateHydrated = null,
        $driver = "",
        $pkField = "id", $limit = 20,
         $jsonType = 'minimal',
        \Closure $callbackSelect = null,
    )
    {
        $type = "rows";
        return self::generateSelectDataForms(
            $field, $label,
            $model, $model_label,
            $model_label_formula, $is_required,
            $defaultValue,
            $addWhere,
            $callbackAfterStateUpdated,
            $callbackAfterStateHydrated,
            $driver,
            $pkField, $limit,
            $type,
            $jsonType,
            $callbackSelect
        );

    }

    public static function generateSelectTextForms(
        $field = "", $label = "",
        $model = Model::class | Builder::class, $model_label = "",
        $model_label_formula = "", $is_required = false,
        $defaultValue = null,
        \Closure $addWhere = null,
        \Closure $callbackAfterStateUpdated = null,
        \Closure $callbackAfterStateHydrated = null,
        $driver = "",
        $pkField = "id", $limit = 20,
        $jsonType = 'minimal',
        \Closure $callbackSelect = null,
    )
    {
        $type = "text";
        return self::generateSelectDataForms(
            $field, $label,
            $model, $model_label,
            $model_label_formula, $is_required,
            $defaultValue,
            $addWhere,
            $callbackAfterStateUpdated,
            $callbackAfterStateHydrated,
            $driver,
            $pkField, $limit,
            $type,
            $jsonType,
            $callbackSelect,
        );

    }

    protected static function generateSelectDataForms(
        $field = "", $label = "",
        $model = Model::class | Builder::class, $model_label = "",
        /* $model_label_formula
         * example input : {{s.nama}} ({{s.code}}s)
         * example output : CONCAT(s.nama, ' (', s.code, 's)')
         */
        $model_label_formula = "",
        $is_required = false,
        $defaultValue = null,
        \Closure $addWhere = null,
        \Closure $callbackAfterStateUpdated = null,
        \Closure $callbackAfterStateHydrated = null,
        $driver = "",
        $pkField = "id", $limit = 20,
        $type = "row",
        $jsonType = 'minimal',
        \Closure $callbackSelect = null,
    )
    {
        if ($type == "single") {
            $field_id = $field;
            $field_data = $field;
        } else {
            $field_id = $field . '_id';
            if ($type == "rows") {
                $field_id = $field . '_ids';
            }

            if ($type == "row") {
                $field_data = $field . '_row';
            } elseif ($type == "rows") {
                $field_data = $field . '_rows';
            } elseif ($type == "text") {
                $field_data = $field . '_text';
            } else {
                $field_data = $field . '_row';
            }
        }

        if (empty($driver)) {
            $driver = SqlHelper::getDriverName();
        }
        $like = "ilike";
        if ($driver == "mysql") {
            $like = "like";
        }

        if (!empty($model_label_formula)) {
            $model_label_formula = SqlHelper::formatToConcatSql($model_label_formula);
            $selectRaw = "{$pkField}, {$model_label_formula} as {$model_label}";
        } else {
            $model_label_formula = $model_label;
            $selectRaw = "{$pkField}, {$model_label}";
        }

        $selectField = Select::make($field_id)
            ->label($label)
            ->reactive()
            ->getSearchResultsUsing(function (string $search, callable $get, callable $set)
            use (
                $addWhere, $type, $like, $selectRaw, $defaultValue, $limit,
                $pkField, $field, $field_id, $field_data, $label,
                $model, $model_label, $model_label_formula
            ) {

                $query = $model instanceof Builder ? $model : $model::query();
                if ($addWhere instanceof \Closure) {
                    $availableParams = [
                        'query' => $query,
                        'search' => $search,
                        'get' => $get,
                        'set' => $set,
                        'type' => $type,
                        'like' => $like,
                        'selectRaw' => $selectRaw,
                        'defaultValue' => $defaultValue,
                        'limit' => $limit,
                        'pkField' => $pkField,
                        'field' => $field,
                        'field_id' => $field_id,
                        'field_data' => $field_data,
                        'label' => $label,
                        'model' => $model,
                        'model_label' => $model_label,
                        'model_label_formula' => $model_label_formula,
                    ];

                    // Deteksi nama-nama parameter yang diminta oleh callback
                    $reflection = new \ReflectionFunction($addWhere);
                    $args = [];

                    foreach ($reflection->getParameters() as $param) {
                        $name = $param->getName();
                        $args[] = $availableParams[$name] ?? null;
                    }

                    // Jalankan callback dengan parameter sesuai nama
                    // like $query = $addWhere($query) but with optional additional parameters
                    $query = $addWhere(...$args);
                }
                return $query->selectRaw($selectRaw)
                    ->whereRaw("{$model_label_formula} {$like} '%{$search}%'")
                    ->limit($limit)
                    ->pluck($model_label, $pkField)->toArray();
            })
            ->getOptionLabelUsing(function ($value)
            use ($selectRaw, $model_label, $model, $pkField) {
                return ($model instanceof Builder ? $model : $model::query())->selectRaw($selectRaw)
                    ->where($pkField, $value)->first()?->{$model_label};
            })
            ->options(function (callable $get, callable $set)
            use (
                $addWhere, $type, $like, $selectRaw, $defaultValue, $limit,
                $pkField, $field, $field_id, $field_data, $label,
                $model, $model_label, $model_label_formula
            ) {

                $query = $model instanceof Builder ? $model : $model::query();
                if ($addWhere instanceof \Closure) {
                    $availableParams = [
                        'query' => $query,
                        'get' => $get,
                        'set' => $set,
                        'type' => $type,
                        'like' => $like,
                        'selectRaw' => $selectRaw,
                        'defaultValue' => $defaultValue,
                        'limit' => $limit,
                        'pkField' => $pkField,
                        'field' => $field,
                        'field_id' => $field_id,
                        'field_data' => $field_data,
                        'label' => $label,
                        'model' => $model,
                        'model_label' => $model_label,
                        'model_label_formula' => $model_label_formula,
                    ];

                    // Deteksi nama-nama parameter yang diminta oleh callback
                    $reflection = new \ReflectionFunction($addWhere);
                    $args = [];

                    foreach ($reflection->getParameters() as $param) {
                        $name = $param->getName();
                        $args[] = $availableParams[$name] ?? null;
                    }

                    // Jalankan callback dengan parameter sesuai nama
                    // like $query = $addWhere($query) but with optional additional parameters
                    $query = $addWhere(...$args);
                }
                return $query->selectRaw($selectRaw)
                    ->limit($limit)
                    ->pluck($model_label, $pkField)
                    ->toArray();
            })
            ->reactive()
            ->required($is_required)
            ->searchable()
            ->afterStateHydrated(function ($state, callable $set, $get, $component)
            use (
                $callbackAfterStateHydrated, $type, $like, $selectRaw, $defaultValue, $limit,
                $pkField, $field, $field_id, $field_data, $label,
                $model, $model_label, $model_label_formula, $jsonType
            ) {

                if ($defaultValue) {
                    $query = $model instanceof Builder ? $model : $model::query();
                    if ($type == "text") {
                        $query = $query->selectRaw($selectRaw);
                    }

                    if ($type == "rows") {
                        $data = $query->whereIn($pkField, $defaultValue)->get();
                    } else {
                        $data = $query->where($pkField, $defaultValue)->first();
                    }

                    if ($data) {
                        $set($field_id, $data->{$pkField});
                        if ($type == "single") {

                        } else if ($type == "row") {
                            if($jsonType == 'full'){
                                $set($field_data, $data->toArray());
                            }else{
                                $set($field_data, $data->toArrayJson());
                            }
                        } elseif ($type == "rows") {
                            if($jsonType == 'full'){
                                $set($field_data, json_encode($data->toArray)());
                            }else{
                                $set($field_data, json_encode($data->toArrayJson()));
                            }
                        } elseif ($type == "text") {
                            $set($field_data, $data->{$model_label});
                        } else {
                            if($jsonType == 'full'){
                                $set($field_data, $data->toArray());
                            }else{
                                $set($field_data, $data->toArrayJson());
                            }
                        }
                    } else {
                        if ($type == "text") {
                            $set($field_data, "");
                        } else {
                            $set($field_data, null);
                        }
                    }
                }

                if ($callbackAfterStateHydrated !== null) {
                    // Semua argumen yang tersedia
                    $availableParams = [
                        'state' => $state,
                        'set' => $set,
                        'get' => $get,
                        'component' => $component,
                        'type' => $type,
                        'like' => $like,
                        'selectRaw' => $selectRaw,
                        'defaultValue' => $defaultValue,
                        'limit' => $limit,
                        'pkField' => $pkField,
                        'field' => $field,
                        'field_id' => $field_id,
                        'field_data' => $field_data,
                        'label' => $label,
                        'model' => $model,
                        'model_label' => $model_label,
                        'model_label_formula' => $model_label_formula,
                        'jsonType' => $jsonType
                    ];

                    // Deteksi nama-nama parameter yang diminta oleh callback
                    $reflection = new \ReflectionFunction($callbackAfterStateHydrated);
                    $args = [];

                    foreach ($reflection->getParameters() as $param) {
                        $name = $param->getName();
                        $args[] = $availableParams[$name] ?? null;
                    }

                    // Jalankan callback dengan parameter sesuai nama
                    $callbackAfterStateHydrated(...$args);
                }
            })
            ->afterStateUpdated(function ($state, callable $set, $get, $old, $component)
            use (
                $callbackAfterStateUpdated, $type, $like, $selectRaw, $defaultValue, $limit,
                $pkField, $field, $field_id, $field_data, $label,
                $model, $model_label, $model_label_formula, $jsonType
            ) {

                if ($state) {
                    $query = $model instanceof Builder ? $model : $model::query();
                    if ($type == "text") {
                        $query = $query->selectRaw($selectRaw);
                    }

                    if ($type == "rows") {
                        $data = $query->whereIn($pkField, $state)->get();
                    } else {
                        $data = $query->where($pkField, $state)->first();
                    }

                    if ($data) {

                        if ($type == "single") {

                        } else if ($type == "row") {
                            if($jsonType == 'full'){
                                $set($field_data, $data->toArray());
                            }else{
                                $set($field_data, $data->toArrayJson());
                            }
                        } elseif ($type == "rows") {
                            if($jsonType == 'full'){
                                $set($field_data, json_encode($data->toArray)());
                            }else{
                                $set($field_data, json_encode($data->toArrayJson()));
                            }
                        } elseif ($type == "text") {
                            $set($field_data, $data->{$model_label});
                        } else {
                            if($jsonType == 'full'){
                                $set($field_data, $data->toArray());
                            }else{
                                $set($field_data, $data->toArrayJson());
                            }
                        }
                    } else {
                        if ($type == "text") {
                            $set($field_data, "");
                        } else {
                            $set($field_data, null);
                        }
                    }
                }
                if ($callbackAfterStateUpdated !== null) {
                    // Semua argumen yang tersedia
                    $availableParams = [
                        'state' => $state,
                        'old' => $old,
                        'set' => $set,
                        'get' => $get,
                        'component' => $component,
                        'type' => $type,
                        'like' => $like,
                        'selectRaw' => $selectRaw,
                        'defaultValue' => $defaultValue,
                        'limit' => $limit,
                        'pkField' => $pkField,
                        'field' => $field,
                        'field_id' => $field_id,
                        'field_data' => $field_data,
                        'label' => $label,
                        'model' => $model,
                        'model_label' => $model_label,
                        'model_label_formula' => $model_label_formula,
                        'jsonType' => $jsonType
                    ];

                    // Deteksi nama-nama parameter yang diminta oleh callback
                    $reflection = new \ReflectionFunction($callbackAfterStateUpdated);
                    $args = [];

                    foreach ($reflection->getParameters() as $param) {
                        $name = $param->getName();
                        $args[] = $availableParams[$name] ?? null;
                    }

                    // Jalankan callback dengan parameter sesuai nama
                    $callbackAfterStateUpdated(...$args);
                }
            });
        if($callbackSelect != null){
            $availableParams = [
                'select' => $selectField,
                'type' => $type,
                'like' => $like,
                'selectRaw' => $selectRaw,
                'defaultValue' => $defaultValue,
                'limit' => $limit,
                'pkField' => $pkField,
                'field' => $field,
                'field_id' => $field_id,
                'field_data' => $field_data,
                'label' => $label,
                'model' => $model,
                'model_label' => $model_label,
                'model_label_formula' => $model_label_formula,
            ];
            $reflection = new \ReflectionFunction($callbackSelect);
            $args = [];

            foreach ($reflection->getParameters() as $param) {
                $name = $param->getName();
                $args[] = $availableParams[$name] ?? null;
            }
            $callbackSelect(...$args);
        }
        if ($type == "rows") {
            $selectField = $selectField->multiple();
        }

        if ($type == "single") {
            return $selectField;
        } else {
            return [
                $selectField,
                Hidden::make($field_data)
            ];
        }
    }

    public static function generateJsonColumnObject(
        $field = "", $property = "",
        $isSearchable = true, $label = null
    )
    {
        $column = TextColumn::make($field . '.' . $property);
        if ($isSearchable) {
            $column = $column->searchable(
                condition: [">'" . $property . "'"]
            );
        }
        if ($label) {
            $column = $column->label($label);
        }
        return $column;
    }
}
