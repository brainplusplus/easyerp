<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ir_settings', function (Blueprint $table): void {
            $table->uuid('id')->primary();

            $table->string('group');
            $table->string('name');
            $table->boolean('locked')->default(false);
            $table->jsonb('payload');

            $table->timestamps();

            $table->unique(['group', 'name']);
        });
    }
	
	 public function down()
    {
        Schema::dropIfExists('ir_settings');
    }
};
