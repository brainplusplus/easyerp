<?php

namespace App\Traits\Filament;

use Illuminate\Support\Str;

trait OverrideFormComponentLabel
{
    public function getLabel(): ?string
    {
        // Jika label sudah diset secara eksplisit, pakai label itu
        if ($this->label !== null) {
            return parent::getLabel();
        }

        // Jika belum diset, generate label dari nama field
        return Str::of($this->getName())
            ->replace(['_', '-'], ' ')       // Ganti underscore/dash dengan spasi
            ->studly()                       // Ubah jadi PascalCase (Studly)
            ->replaceMatches('/([a-z])([A-Z])/', '$1 $2'); // Tambah spasi antar camel
    }
}
