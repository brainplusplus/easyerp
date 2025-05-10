<?php

namespace App\Traits\Helpers\Filament\Forms\Components;

use App\Models\Resources\ResAdministrativeDivision;
use App\Models\Resources\ResCountry;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

trait HasFormSelectAddressGenerators
{
    public static function generateAdministrativeAddress($defaultCountryCode="ID",$isRequired=false, $lang="en"){
        $country = ResCountry::where('code', $defaultCountryCode)->first();
//        dd($country?->id);
        $countryForm = Select::make('country_id')
            ->label('Country')
//            ->searchable()
            ->required($isRequired)
//            ->getSearchResultsUsing(fn (string $search): array => ResCountry::where('name', 'like', "%{$search}%")->select('id','name')->pluck('name', 'id')->toArray())
//            ->getOptionLabelUsing(fn ($value): ?string => ResCountry::find($value)?->name)
            ->options(function (callable $get) use($defaultCountryCode) {
                $query = ResCountry::query();
                if (!empty($defaultCountryCode)) {
                    return $query->where('code', $defaultCountryCode)->pluck('name', 'id');
                }
                return $query
//                    ->where('code', $defaultCountryCode)
                    ->pluck('name', 'id');
            })
//            ->default(fn () => ResCountry::where('code', $defaultCountryCode)->value('id'))
            ->reactive()
            ->afterStateUpdated(function ($state, callable $set) {
                $country = ResCountry::find($state);
                if ($country) {
                    $set('country', $country->toArray());
                } else {
                    $set('country', '{}');
                }
            })
//            ->default(function ($record) use ($defaultCountryCode) {
//                $id = ResCountry::where('code', $defaultCountryCode)->first()->id;
//                return $id;
//            })
        ;
//        dd($country);
//        if($country){
//            $countryForm = $countryForm->default($country->id);
//        }
        return [
            Textarea::make('address'),
            Textarea::make('address_line_2'),
            TextInput::make('postal_code'),
            TextInput::make('neighborhood_code')->label('RT/RW'),
            $countryForm,
            Select::make('state_id')
                ->label('State')
//               ->searchable()
                ->required($isRequired)
//               ->getSearchResultsUsing(function (string $search, callable $get) {
//                   $country_id = $get('country_id');
//                   if($country_id) {
//                       return ResAdministrativeDivision::where('name', 'like', "%{$search}%")
//                           ->where('country_id', $country_id)->where('level', 1)
//                           ->select('id', 'name')
//                           ->limit(20)
//                           ->pluck('name', 'id')->toArray();
//                   }
//                   return [];
//                })
//               ->getOptionLabelUsing(fn ($value): ?string => ResAdministrativeDivision::find($value)?->name)
                ->options(function (callable $get) use($defaultCountryCode) {
                    $country_id = $get('country_id');
                    if($country_id){
                        return ResAdministrativeDivision::query()
                            ->where('country_id', $country_id)
                            ->where('level', 1)
//                           ->limit(20)
                            ->pluck('name', 'id');
                    }
                    return [];
                })
//            ->options(ResAdministrativeDivision::where('country_code', 'ID')->where('level', 1)->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set('state', $administrative_level->toArray());
                    } else {
                        $set('state', '{}');
                    }
                }),

            Select::make('city_id')
                ->label('City')
                ->required($isRequired)
//                ->getSearchResultsUsing(function (string $search, callable $get) {
//                    $state_id = $get('state_id');
//                    if($state_id) {
//                        return ResAdministrativeDivision::where('name', 'like', "%{$search}%")
//                            ->where('parent_id', $state_id)->where('level', 2)
//                            ->select('id', 'name')
//                            ->limit(20)
//                            ->pluck('name', 'id')->toArray();
//                    }
//                    return [];
//                })
//                ->getOptionLabelUsing(fn ($value): ?string => ResAdministrativeDivision::find($value)?->name)
                ->options(function (callable $get) use($defaultCountryCode) {
                    $state_id = $get('state_id');
                    if($state_id) {
                        return ResAdministrativeDivision::query()
                            ->where('parent_id', $state_id)
                            ->where('level', 2)
//                            ->limit(20)
                            ->pluck('name', 'id');
                    }
                    return [];
                })
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set('city', $administrative_level->toArray());
                    } else {
                        $set('city', '{}');
                    }
                }),

            Select::make('sub_district_id')
                ->label('Sub District')
                ->required($isRequired)
//                ->getSearchResultsUsing(function (string $search, callable $get) {
//                    $city_id = $get('city_id');
//                    if($city_id) {
//                        return ResAdministrativeDivision::where('name', 'like', "%{$search}%")
//                            ->where('parent_id', $city_id)->where('level', 3)
//                            ->select('id', 'name')
//                            ->limit(20)
//                            ->pluck('name', 'id')->toArray();
//                    }
//                    return [];
//                })
//                ->getOptionLabelUsing(fn ($value): ?string => ResAdministrativeDivision::find($value)?->name)
                ->options(function (callable $get) use($defaultCountryCode) {
                    $city_id = $get('city_id');
                    if($city_id) {
                        return ResAdministrativeDivision::query()
                            ->where('parent_id', $city_id)
                            ->where('level', 3)
//                            ->limit(20)
                            ->pluck('name', 'id');
                    }
                    return [];
                })
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set('sub_district', $administrative_level->toArray());
                    } else {
                        $set('sub_district', '{}');
                    }
                }),

            Select::make('village_id')
                ->label('Desa/Kelurahan')
                ->required($isRequired)
//                ->getSearchResultsUsing(function (string $search, callable $get) {
//                    $sub_district_id = $get('sub_district_id');
//                    if($sub_district_id) {
//                        return ResAdministrativeDivision::where('name', 'like', "%{$search}%")
//                            ->where('parent_id', $sub_district_id)->where('level', 4)
//                            ->select('id', 'name')
//                            ->limit(20)
//                            ->pluck('name', 'id')->toArray();
//                    }
//                    return [];
//                })
//                ->getOptionLabelUsing(fn ($value): ?string => ResAdministrativeDivision::find($value)?->name)
                ->options(function (callable $get) use($defaultCountryCode) {
                    $sub_district_id = $get('sub_district_id');
                    if($sub_district_id) {
                        return ResAdministrativeDivision::query()
                            ->where('parent_id', $sub_district_id)
                            ->where('level', 4)
//                            ->limit(20)
                            ->pluck('name', 'id');
                    }
                    return [];
                })
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set('village', $administrative_level->toArray());
                    } else {
                        $set('village', '{}');
                    }
                }),

            Hidden::make('state'),
            Hidden::make('city'),
            Hidden::make('sub_district'),
            Hidden::make('village'),
        ];
    }
}
