<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Recruitment\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \Modules\Recruitment\Database\Seeders\RecStageStatusSeeder::up();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
