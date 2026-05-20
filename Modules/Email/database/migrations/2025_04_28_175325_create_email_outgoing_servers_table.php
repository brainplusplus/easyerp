<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Email\Enhancements\Blueprint;
use Illuminate\Support\Facades\DB;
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

        $schema->create('email_outgoing_servers', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->string("name");
            $table->string("from_filter")->nullable();
            $table->string("smtp_authentication")->nullable();
            $table->string("smtp_encryption")->nullable();
            $table->boolean("smtp_debug")->nullable();
            $table->string("smtp_host")->nullable();
            $table->integer("smtp_port")->default(25)->nullable();
            $table->string("smtp_user")->nullable();
            $table->string("smtp_pass")->nullable();
            $table->string("smtp_ssl_certificate")->nullable();
            $table->string("smtp_ssl_private_key")->nullable();
            $table->integer("sequence")->default(1)->nullable();
            $table->boolean("is_active")->default(true)->nullable();
            $table->boolean('is_using_seq_number')->default(false);
            $table->jsonArray($driver,"add_fields");
            $table->userByAndTimestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_outgoing_servers');
    }
};
