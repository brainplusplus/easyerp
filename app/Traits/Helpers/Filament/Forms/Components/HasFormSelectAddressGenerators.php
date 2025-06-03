<?php

namespace App\Traits\Helpers\Filament\Forms\Components;

use App\Filament\Forms\Components\Fieldset;
use App\Models\Resources\ResAdministrativeDivision;
use App\Models\Resources\ResCountry;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Str;

trait HasFormSelectAddressGenerators
{
    public static function generateAdministrativeAddress(
        $defaultCountryCode="ID",$isRequired=false, $lang="en",
        $prefix="", $isUsingFieldset=true,
        $isAllCountry=true, $label=""){
        $mapLabel = [
            "id" => [
                "country" => "Negara",
                "state" => "Provinsi",
                "city" => "Kabupaten/Kota",
                "sub_district" => "Kecamatan",
                "village" => "Desa/Kelurahan",
                "address" => "Alamat",
                "address_line_2" => "Alamat Tambahan",
                "postal_code" => "Kode Pos",
                "neighborhood_code" => "RT/RW",
            ],
            "en" => [
                "country" => "Country",
                "state" => "State",
                "city" => "City",
                "sub_district" => "Sub District",
                "village" => "Village",
                "address" => "Address",
                "address_line_2" => "Address Line 2",
                "postal_code" => "Postal Code",
                "neighborhood_code" => "RT/RW",
            ]
        ];

        $prefixLabel = "";
        if(!empty($label)){
            $prefixLabel = $label." ";
        }
        if($isUsingFieldset){
            $prefixLabel = "";
        }

        $defaultLang = isset($mapLabel[$lang]) ? $lang : "en";
        $formLabels = [
            "country" => $prefixLabel.$mapLabel[$defaultLang]["country"],
            "state" => $prefixLabel.$mapLabel[$defaultLang]["state"],
            "city" => $prefixLabel.$mapLabel[$defaultLang]["city"],
            "sub_district" => $prefixLabel.$mapLabel[$defaultLang]["sub_district"],
            "village" => $prefixLabel.$mapLabel[$defaultLang]["village"],
            "address" => $prefixLabel.$mapLabel[$defaultLang]["address"],
            "address_line_2" => $prefixLabel.$mapLabel[$defaultLang]["address_line_2"],
            "postal_code" => $prefixLabel.$mapLabel[$defaultLang]["postal_code"],
            "neighborhood_code" => $prefixLabel.$mapLabel[$defaultLang]["neighborhood_code"],
        ];

        if(!empty($prefix)){
            $prefix = $prefix."_";
        }
        //        dd($country?->id);
        $countryForm = Select::make($prefix.'country_id')
            ->label($formLabels['country'])
            ->searchable()
            ->required($isRequired)
            ->getSearchResultsUsing(function (string $search) use($defaultCountryCode, $isAllCountry) {
                $first = ResCountry::query()->where('code', $defaultCountryCode)
                    ->limit(1)
                    ->pluck('name', 'id')->toArray();
                if($isAllCountry) {
                    $second = ResCountry::where('name', 'ilike', "%{$search}%")
                        ->where('code', '!=', $defaultCountryCode)
                        ->limit(20)
                        ->select('id', 'name')
                        ->pluck('name', 'id')->toArray();
                    $combined = $first + $second;
                    return $combined;
                }else{
                    return $first;
                }
            })
            ->getOptionLabelUsing(fn ($value): ?string => ResCountry::find($value)?->name)
            ->options(function (callable $get) use($defaultCountryCode, $isAllCountry) {
                $query = ResCountry::query();
                if (!empty($defaultCountryCode)) {
                    $first = (clone $query)->where('code', $defaultCountryCode)
                        ->limit(1)
                        ->pluck('name', 'id')->toArray();
                    if($isAllCountry) {
                        $second = (clone $query)->where('code', '!=', $defaultCountryCode)
                            ->limit(20)
                            ->pluck('name', 'id')->toArray();
                        $combined = $first + $second;
                        return $combined;
                    }else{
                        return $first;
                    }
                }
                return $query
//                    ->where('code', $defaultCountryCode)
                    ->pluck('name', 'id');
            })
            ->reactive()
            ->afterStateHydrated(function($component, $state, $set) use($defaultCountryCode, $prefix) {
                if(empty($state)){
                    $set($prefix.'country_id', null);
                    $set($prefix.'country_row', '{}');
                }
                if(!empty($defaultCountryCode) && empty($state)){
                    $country = ResCountry::where('code', $defaultCountryCode)->first();
                    if($country){
                        $set($prefix.'country_id', $country->id);
                        $set($prefix.'country_row', $country->toArrayJson());
                    }else{
                        $set($prefix.'country_id', null);
                        $set($prefix.'country_row', '{}');
                    }
                }
            })
            ->afterStateUpdated(function ($state, callable $set) use($prefix) {
                $country = ResCountry::find($state);
                if ($country) {
                    $set($prefix.'country_row', $country->toArrayJson());
                } else {
                    $set($prefix.'country_row', '{}');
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
        $forms = [
            $countryForm,
            Select::make($prefix.'state_id')
                ->label($formLabels['state'])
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
                ->options(function (callable $get) use($defaultCountryCode, $prefix) {
                    $country_id = $get($prefix.'country_id');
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
                ->afterStateUpdated(function ($state, callable $set) use($prefix) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set($prefix.'state_row', $administrative_level->toArrayJson());
                    } else {
                        $set($prefix.'state_row', '{}');
                    }
                }),

            Select::make($prefix.'city_id')
                ->label($formLabels['city'])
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
                ->options(function (callable $get) use($defaultCountryCode, $prefix) {
                    $state_id = $get($prefix.'state_id');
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
                ->afterStateUpdated(function ($state, callable $set)  use($prefix) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set($prefix.'city_row', $administrative_level->toArrayJson());
                    } else {
                        $set($prefix.'city_row', '{}');
                    }
                }),

            Select::make($prefix.'sub_district_id')
                ->label($formLabels['sub_district'])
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
                ->options(function (callable $get) use($defaultCountryCode,$prefix) {
                    $city_id = $get($prefix.'city_id');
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
                ->afterStateUpdated(function ($state, callable $set) use($prefix) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set($prefix.'sub_district_row', $administrative_level->toArrayJson());
                    } else {
                        $set($prefix.'sub_district_row', '{}');
                    }
                }),

            Select::make($prefix.'village_id')
                ->label($formLabels['village'])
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
                ->options(function (callable $get) use($defaultCountryCode, $prefix) {
                    $sub_district_id = $get($prefix.'sub_district_id');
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
                ->afterStateUpdated(function ($state, callable $set) use($prefix) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set($prefix.'village_row', $administrative_level->toArrayJson());
                    } else {
                        $set($prefix.'village_row', '{}');
                    }
                }),
            Textarea::make($prefix.'address')->label($formLabels['address'])
                ->required($isRequired),
            Textarea::make($prefix.'address_line_2')->label($formLabels['address_line_2'])
                ->required(false),
            TextInput::make($prefix.'postal_code')->label($formLabels['postal_code'])
                ->required($isRequired),
            TextInput::make($prefix.'neighborhood_code')->label($formLabels['neighborhood_code'])
                ->required($isRequired),

            Hidden::make($prefix.'country_row'),
            Hidden::make($prefix.'state_row'),
            Hidden::make($prefix.'city_row'),
            Hidden::make($prefix.'sub_district_row'),
            Hidden::make($prefix.'village_row'),
        ];
        if($isUsingFieldset){
            $label = empty($label) ? Str::pascal($prefix) : $label;
            $forms = [Fieldset::make($label)->schema($forms)->columns(4)];
        }
        return $forms;
    }
}
