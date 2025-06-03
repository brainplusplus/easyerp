<?php

namespace App\Models\Resources;

use App\Traits\FromCodeUuid;
use App\Traits\HasJsonColumns;
use App\Traits\TimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResDocumentType extends Model
{
    use HasFactory, FromCodeUuid, HasJsonColumns, TimestampsAndSoftDeletesAndUser;

    protected $table = 'res_document_types';
    //

    protected $guarded = []; // Semua atribut boleh diisi massal


    protected $casts = [
//        'grouping' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }
}
