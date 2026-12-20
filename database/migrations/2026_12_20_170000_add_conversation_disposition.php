<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->string('disposition', 20)->default('active')->index();
            $table->timestamp('disposition_changed_at')->nullable();
            $table->foreignId('disposition_changed_by')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::create('conversation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event', 40);
            $table->string('previous_value', 40)->nullable();
            $table->string('new_value', 40)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversation_events');
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('disposition_changed_by');
            $table->dropIndex(['disposition']);
            $table->dropColumn(['disposition', 'disposition_changed_at']);
        });
    }
};
