<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \Database\Seeders\ResUserSeeder::up();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
