<?php

namespace App\Traits\Helpers\Filament\Forms\Components;

use App\Helpers\SqlHelper;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;

trait HasFormSelectGenerators
{
    public static function generateSelectJsonForms(
        $field = "", $label = "",
        $model = Model::class, $model_label = "",
        $model_label_formula = "", $is_required = false
    ){
        $field_id = $field.'_id';
        $field_json = $field.'_row';

        if(!empty($model_label_formula)){
            $model_label_formula = SqlHelper::formatToConcatSql($model_label_formula)." as ".$model_label;
        }else{
            $model_label_formula = $model_label;
        }

        $selectRaw = "id, ".$model_label_formula;

        return [
            Select::make($field_id)
                ->label($label)
                ->getSearchResultsUsing(fn (string $search): array => $model::where($model_label, 'like', "%{$search}%")->select('id',$model_label)->limit(20)->pluck($model_label, 'id')->toArray())
                ->getOptionLabelUsing(fn ($value): ?string => $model::find($value)?->{$model_label})
                ->options($model::query()->selectRaw($selectRaw)->limit(20)->pluck($model_label, 'id'))
                ->reactive()
                ->required($is_required)
                ->searchable()
                ->afterStateUpdated(function ($state, callable $set) use ($field,$field_id, $field_json, $label, $model) {
                    $data = $model::find($state);
                    if ($data) {
                        $set($field_json, json_encode($data->toArray()));
                    } else {
                        $set($field_json, '{}');
                    }
                }),
            Hidden::make($field_json)
        ];
    }

    public static function generateSelectJsonArrayForms(
        $field = "", $label = "",
        $model = Model::class, $model_label = "", $is_required = false
    ){
        $field_id = $field.'_ids';
        $field_json = $field.'_rows';

        return [
            Select::make($field_id)
                ->label($label)
                ->multiple()
                ->getSearchResultsUsing(fn (string $search): array => $model::where($model_label, 'like', "%{$search}%")->select('id',$model_label)->limit(20)->pluck($model_label, 'id')->toArray())
                ->getOptionLabelUsing(fn ($value): ?string => $model::find($value)?->{$model_label})
                ->options($model::query()->select('id',$model_label)->limit(20)->pluck($model_label, 'id'))
                ->reactive()
                ->required($is_required)
                ->searchable()
                ->afterStateUpdated(function ($state, callable $set) use ($field, $field_id, $field_json, $label, $model) {
                    $data = $model::find($state);
                    if ($data) {
                        $set($field_json, json_encode($data->toArray()));
                    } else {
                        $set($field_json, '{}');
                    }
                }),
            Hidden::make($field_json)
        ];
    }

    public static function generateJsonColumnObject(
        $field = "", $property = "",
        $isSearchable = true
    ){
        $column = TextColumn::make($field.'.'.$property);
        if ($isSearchable) {
            return $column->searchable(
                condition: [">'".$property."'"]
            );
        }
        return $column;
    }
}
