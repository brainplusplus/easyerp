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

        $schema->create('email_incoming_servers', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->string("name");
            $table->string("server_type")->nullable();
            $table->string("server_host")->nullable();
            $table->integer("server_port")->nullable();
            $table->string("server_user")->nullable();
            $table->string("server_pass")->nullable();
            $table->boolean("is_ssl")->default(true)->nullable();
            $table->text("server_configuration")->nullable();
            $table->text("server_script")->nullable();
            $table->string("priority")->nullable();
            $table->boolean("is_keep_attachments")->default(true)->nullable();
            $table->string("is_keep_original")->default(false)->nullable();
            $table->string("create_new_record_in_table")->nullable();
            $table->string("create_new_record_configuration")->nullable();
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
        Schema::dropIfExists('email_incoming_servers');
    }
};
