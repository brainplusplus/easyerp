<?php

namespace Database\Seeders;

use App\Helpers\StringHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use App\Models\Resources\ResUser;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResUserSeeder extends Seeder
{
    const TABLE = 'res_users';
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        self::up();
    }

    public static function seed($company, $email = 'admin@admin.com'): void{
        $upsertData = [];
        $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$company->id.$email);
        $upsertData[] = [
            'id' => $id,
            'name' => 'Super Admin',
            'email' => $email,
            'password' => bcrypt('bismillah234'),
            'is_administrator' => true,
            'company_id' => $company->id,
            'company_row' => json_encode($company->toArrayJson()),
            'created_at' => now(),
            'updated_at' => now(),
        ];
        ResUser::upsert($upsertData,['id'], ['name', 'email', 'password', 'is_superadmin', 'company_id', 'company_row']);
    }

    public static function up(): void
    {
        $company = TenancyHelper::getCurrentCompany();
        self::seed($company);
    }
}
