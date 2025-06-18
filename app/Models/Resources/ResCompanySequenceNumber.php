<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Helpers\StringHelper;
use App\Traits\FromCodeUuid;
use App\Traits\FromCompanyIdCodeUuid;
use App\Traits\HasJsonColumns;
use Carbon\Carbon;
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
        'group_rows' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }


    /*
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
*/
    public static function getNextNumber($companyId, $code, $data = [], $groupCode = null)
    {
        return DB::transaction(function () use ($companyId, $code, $data, $groupCode) {
            $now = Carbon::now();
            $keyContext = [
                'object' => $data,
                'now' => $now,
            ];

            $row = self::where('company_id', $companyId)
                ->where('code', $code)
                ->lockForUpdate()
                ->first();

            if (!$row) {
                throw new \Exception("Sequence not found.");
            }

            $groupRows = $row->group_rows ?? [];

            $targetGroupIndex = collect($groupRows)->search(function ($g) use ($groupCode) {
                return $groupCode
                    ? $g['code'] === $groupCode
                    : ($g['is_default'] ?? false) === true;
            });

            if ($targetGroupIndex === false) {
                throw new \Exception("Group not found.");
            }

            $targetGroup = &$groupRows[$targetGroupIndex];

            $sequenceKeyTemplate = $targetGroup['sequence_key'] ?? null;
            if (!$sequenceKeyTemplate) {
                throw new \Exception("Missing sequence_key in group.");
            }

            $renderedKey = StringHelper::renderStringTemplate($sequenceKeyTemplate, $keyContext);

            $sequences = $targetGroup['sequences'] ?? [];

            // Cari sequence dengan key cocok
            $sequenceIndex = collect($sequences)->search(fn ($seq) => $seq['key'] === $renderedKey);

            if ($sequenceIndex === false) {
                // Tambahkan jika belum ada
                $sequences[] = [
                    'key' => $renderedKey,
                    'step_sequence' => 1,
                    'next_sequence' => 1,
                ];
                $sequenceIndex = count($sequences) - 1;
            }

            $sequence = &$sequences[$sequenceIndex];
            $next = $sequence['next_sequence'] ?? 1;
            $step = $sequence['step_sequence'] ?? 1;
            $sequence['next_sequence'] = $next + $step;

            // Simpan ulang
            $targetGroup['sequences'] = $sequences;
            $groupRows[$targetGroupIndex] = $targetGroup;

            self::where('id', $row->id)->update([
                'group_rows' => json_encode($groupRows),
            ]);

            // Format final
            $prefix = StringHelper::renderStringTemplate($targetGroup['prefix'] ?? '', $keyContext);
            $suffix = StringHelper::renderStringTemplate($targetGroup['suffix'] ?? '', $keyContext);
            $length = $targetGroup['sequence_length'] ?? 0;

            $number = str_pad($next, $length, '0', STR_PAD_LEFT);
            return $prefix . $number . $suffix;
        });
    }
}
