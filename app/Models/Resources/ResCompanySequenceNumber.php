<?php

namespace App\Models\Resources;

use App\Casts\JsonObject;
use App\Traits\FromCodeUuid;
use App\Traits\FromCompanyIdCodeUuid;
use App\Traits\HasJsonColumns;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ResCompanySequenceNumber extends Model
{
    use HasFactory, FromCompanyIdCodeUuid, HasJsonColumns;

    public $timestamps = true;

    protected $table = 'res_company_sequence_numbers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
//    protected $fillable = [
//        'company_id',
//        'company',
//        'name',
//        'code',
//        'numbering_default',
//        'module_id',
//        'module',
//        'prefix',
//        'suffix',
//        'step_sequence',
//        'next_sequence',
//        'digit_size',
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal


    protected $casts = [
        'company_row' => JsonObject::class,
        'module_row' => JsonObject::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }

    public static function getNextNumber($company_id, $code)
    {
        return DB::transaction(function () use ($company_id, $code) {
            // Lock the row for update to avoid race conditions
            $sequence = self::where('company_id', $company_id)
                ->where('code', $code)
                ->lockForUpdate()
                ->first();

            if (!$sequence) {
                throw new \Exception("Sequence not found for company_id: $company_id and code: $code");
//                return false;
            }

            $year = date('Y');
            $month = date('m');

            $currentNumber = str_pad($sequence->next_sequence, $sequence->digit_size, '0', STR_PAD_LEFT);

            // Parse the prefix and suffix
            $prefix = $sequence->prefix;
            $prefix = str_replace('%(Year)s', $year, $prefix);
            $prefix = str_replace('%(Month)s', $month, $prefix);
            $suffix = $sequence->suffix;
            $suffix = str_replace('%(Year)s', $month, $suffix);
            $suffix = str_replace('%(Month)s', $month, $suffix);

            // Generate the next number
            $nextNumber = "{$prefix}{$currentNumber}{$suffix}";

            // Increment the next sequence number
            $sequence->next_sequence += $sequence->step_sequence;
            $sequence->save();

            return $nextNumber;
        });
    }
}
