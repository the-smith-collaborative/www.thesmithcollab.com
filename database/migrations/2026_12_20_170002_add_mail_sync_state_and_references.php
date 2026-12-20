<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            // Null keeps tags in older, already-sent threads working.
            $table->string('reply_reference', 48)->nullable()->unique();
        });
        Schema::create('mail_sync_states', function (Blueprint $table) {
            $table->string('scope_key', 64)->primary();
            $table->timestamp('started_at');
            $table->timestamp('cursor_at');
            $table->timestamp('last_success_at')->nullable();
            $table->timestamp('last_failure_at')->nullable();
            $table->unsignedInteger('last_added')->default(0);
            $table->string('last_result', 35)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_sync_states');
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique(['reply_reference']);
            $table->dropColumn('reply_reference');
        });
    }
};
