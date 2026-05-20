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

        $schema->create('email_messages', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->parent_row($driver, false); //references
            $table->template_row($driver,"", false);
            $table->string("subject")->nullable();
            $table->string("email_from")->nullable();
            $table->string("email_to")->nullable();
            $table->jsonArray($driver, "email_to_partners");
            $table->string("email_cc")->nullable();
            $table->string("email_reply_to")->nullable();
            $table->timestamp('scheduled_send_at')->nullable();
            $table->text('content')->nullable();
            $table->boolean('is_auto_delete')->default(true);
            $table->boolean('is_notification')->default(false);
            $table->string('type')->default('email')->nullable();
            $table->uuidMorphs('typeable');  //type: outgoing, incoming, notification, or etc?
            $table->uuidMorphs('messageable'); //realted document
            $table->string('message_id')->nullable();
            $table->text('headers')->nullable();
            $table->outgoing_server_row($driver);
            $table->incoming_server_row($driver);
            $table->jsonArray($driver, "message_attachments");
            $table->text('failure_reasons')->nullable();
            $table->string("module_name")->nullable();
            $table->string("model_name")->nullable();
            $table->string("table_name")->nullable();
            $table->string("model")->nullable();
            $table->string('status')->default('sent');
            $table->boolean('is_using_seq_number')->default(false);
            $table->jsonArray($driver,"add_fields");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_messages');
    }
};
