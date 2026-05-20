<?php

namespace Modules\Recruitment\Database\Seeders;
use App\Helpers\ArrayHelper;
use App\Helpers\StringHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use App\Models\Resources\ResLocation;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\HumanResource\Models\HrEmploymentType;
use Modules\HumanResource\Models\HrJob;
use Modules\HumanResource\Models\HrTag;
use Modules\HumanResource\Models\HrWorkingType;
use Modules\Recruitment\Models\RecRequirement;

class RecJobOpeningSeeder extends Seeder
{
    const MODULE_NAME = 'Recruitment';
    const TABLE = 'rec_job_openings';
    const DATA_FILE_PATH = 'data/data_job_openings.json';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function run(): void
    {
        self::up();
    }

    public static function seed($company) {
        $jsonPath = module_path(self::MODULE_NAME, "database/".self::DATA_FILE_PATH);

        if (!File::exists($jsonPath)) {
            throw new \RuntimeException("File not found: " . $jsonPath);

        }

        $jsonData = File::get($jsonPath);
        $rows = json_decode($jsonData, true);

        if (is_null($rows)) {
            throw new \RuntimeException("Failed to decode JSON data.");

        }

        $upsertData = [];
        $batchSize = 100;
        $all_jobs = HrJob::all();
        $location = ResLocation::query()->first();
        $all_employment_type = HrEmploymentType::all();
        $all_working_type = HrWorkingType::all();
        $all_tag = HrTag::all();
        $all_requirement = RecRequirement::all();

        foreach ($rows as $data) {
//            unset($data['id'], $data['skills'], $data['levels']);
            /*
             $schema->create('rec_job_openings', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_using_date')->default(true);
            $table->timestamp('start_date', 0)->nullable();
            $table->timestamp('end_date', 0)->nullable();
            $table->integer('total_position')->default(1);
            $table->integer('min_experience')->default(0);
            $table->integer('max_experience')->default(0);
            $table->boolean('is_show_salary')->default(true);
            $table->integer('min_salary')->default(0);
            $table->integer('max_salary')->default(0);
            $table->enum('salary_period', ['hourly', 'daily', 'monthly', 'yearly','fixed'])->default('monthly');
            $table->job_row($driver);
            $table->location_row($driver);
            $table->employment_type_row($driver);
            $table->working_type_row($driver);
            $table->hr_tag_rows($driver);
            $table->boolean('has_questions')->default(false);
            $table->jsonArray($driver, 'question_ids');
            $table->jsonArray($driver,'questions');
            $table->boolean('has_requirements')->default(false);
            $table->jsonArray($driver, 'requirement_ids');
            $table->jsonArray($driver, 'requirements');
            $table->enum('status', ['draft', 'inactive', 'active'])->default('inactive');

             */
            $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$company->id.$data['title']);
            $row = [...$data,
                'id' => $id,
                'company_id' => $company->id,
                'company_row' => json_encode($company->toArrayJson()),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
            $row['job_id'] = $all_jobs[$data['job_id']]->id;
            $row['job_row'] = json_encode($all_jobs[$data['job_id']]->toArrayJson());
            $row['location_id'] = $location->id;
            $row['location_row'] = json_encode($location->toArrayJson());
            $row['employment_type_id'] = $all_employment_type[$data['employment_type_id']]->id;
            $row['employment_type_row'] = json_encode($all_employment_type[$data['employment_type_id']]->toArrayJson());
            $row['working_type_id'] = $all_working_type[$data['working_type_id']]->id;
            $row['working_type_row'] = json_encode($all_working_type[$data['working_type_id']]->toArrayJson());
            $tags = $all_tag->filter(function($tag, $key) use ($data) {
                return in_array($key, $data['tag_ids']);  // cocokkan dengan index yang ada di array
            });
            $row['tag_ids'] = json_encode($tags->pluck('id')->toArray());
            $row['tag_rows'] = json_encode($tags->toArrayJson());

            $requirements = $all_requirement->filter(function($requirement, $key) use ($data) {
                return in_array($key, $data['requirement_ids']);  // cocokkan dengan index yang ada di array
            });
            $row['requirement_ids'] = json_encode($requirements->pluck('id')->toArray());
            $row['requirement_rows'] = json_encode($requirements->toArrayJson());
//            dd($row);
            $upsertData[] = $row;

            // When the batch size is reached, perform the upsert and reset the array
            if (count($upsertData) >= $batchSize) {
                DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData, self::TABLE), ['id'], ['title', 'updated_at']);
                $upsertData = []; // Reset the array for the next batch
            }
        }

        // Perform upsert for any remaining data
        if (!empty($upsertData)) {
            DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData, self::TABLE), ['id'], ['title', 'updated_at']);
        }
    }

    public static function up(): void
    {
        $company = TenancyHelper::getCurrentCompany();
        self::seed($company);
    }
}
