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
        $schema = DB::connection()->getSchemaBuilder();
        $driver = DB::getDriverName();

        $schema->blueprintResolver(function($table, $callback) {
            return new Blueprint($table, $callback);
        });
        if (!Schema::hasTable('res_users')) {

            $schema->create('res_users', function (Blueprint $table) use ($driver) {
                $table->uuid('id')->primary();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('avatar_url')->nullable();
                $table->boolean('is_administrator')->default(true);
                $table->boolean('is_superadmin')->default(false);
                $table->group_row($driver);
                $table->company_row($driver);
                $table->company_rows($driver, "allowed");
                $table->rememberToken();
                $table->boolean('is_active')->default(true);
                $table->userByAndTimestampsAndSoftDelete();
            });
        }
        else {
            $schema->table('res_users', function (Blueprint $table) use ($driver) {
                $table->group_row($driver);
            });
        }

        if (!Schema::hasTable('res_password_reset_tokens')) {

            $schema->create('res_password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (!Schema::hasTable('res_sessions')) {
            $schema->create('res_sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->uuid('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
//        Schema::dropIfExists('res_users');
//        Schema::dropIfExists('res_password_reset_tokens');
//        Schema::dropIfExists('res_sessions');
    }
};
