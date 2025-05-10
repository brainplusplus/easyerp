<?php

namespace App\Traits\Helpers\Filament\Forms\Components;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;

trait HasFormTextGenerators
{
    public static function generateCodeByName(){
        return [
            TextInput::make('name')
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                    if (($get('code') ?? '') !== $old) {
                        return;
                    }
                    $set('code', $state);
                })
                ->required()
                ->maxLength(255)
                ->columnSpan(12),
            TextInput::make('code'),
        ];
    }

    public static function generateCodeByNameFormatSlug(){
        return [
            TextInput::make('name')
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                    if (($get('code') ?? '') !== Str::slug($old)) {
                        return;
                    }
                    $set('code', Str::slug($state));
                })
                ->required()
                ->maxLength(255)
                ->columnSpan(12),
            TextInput::make('code'),
        ];
    }

}
