<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \Modules\Inventory\Database\Seeders\InvStockCategorySeeder::up();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
