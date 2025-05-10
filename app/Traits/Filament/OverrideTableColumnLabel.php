<?php

namespace App\Traits\Filament;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Str;

trait OverrideTableColumnLabel
{

//    public function getLabel(): string | Htmlable
//    {
//        $label = $this->evaluate($this->label) ?? (string) str($this->getName())
//            ->beforeLast('.')
//            ->afterLast('.')
//            ->kebab()
//            ->replace(['-', '_'], ' ')
//            ->ucfirst();
//
//        return $this->shouldTranslateLabel ? __($label) : $label;
//    }

    public function getLabel(): string | Htmlable
    {
        // Jika label sudah diset secara eksplisit, pakai label itu
        if ($this->label !== null) {
            return parent::getLabel();
        }

        // Jika belum diset, generate label dari nama field
        $label = Str::of($this->getName())
            ->replace(['_', '-'], ' ')       // Ganti underscore/dash dengan spasi
            ->studly()                       // Ubah jadi PascalCase (Studly)
            ->replaceMatches('/([a-z])([A-Z])/', '$1 $2'); // Tambah spasi antar camel
        return $this->shouldTranslateLabel ? __($label) : $label;

    }
}
