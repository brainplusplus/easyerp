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

        $schema->create('email_templates', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->string("name");
            $table->text('description')->nullable();
            $table->string("module_name")->nullable();
            $table->string("model_name")->nullable();
            $table->string("table_name")->nullable();
            $table->string("model")->nullable();
            $table->string("subject")->nullable();
            $table->text("content")->nullable();
            $table->string("email_from")->nullable();
            $table->boolean("is_default_recipients")->nullable();
            $table->string("email_to")->nullable();
            $table->jsonArray($driver, "email_to_partners");
            $table->string("email_cc")->nullable();
            $table->string("email_reply_to")->nullable();
            $table->language_row($driver);
            $table->outgoing_server_row($driver);
            $table->boolean('is_auto_delete')->default(false)->nullable();
            $table->user_row($driver);
            $table->report_template_rows($driver);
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
        Schema::dropIfExists('email_templates');
    }
};
