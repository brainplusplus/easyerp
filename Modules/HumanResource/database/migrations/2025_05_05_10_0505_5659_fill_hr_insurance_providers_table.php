<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\HumanResource\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \Modules\HumanResource\Database\Seeders\HrInsuranceProviderSeeder::up();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
