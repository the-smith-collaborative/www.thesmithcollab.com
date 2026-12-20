<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // One conversation per form submission, kept together with every email in and out.
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->index();                       // contact | internship
            $table->string('status', 30)->default('new')->index();     // config/admin.php statuses
            $table->string('stage', 30)->nullable();                   // internship only: config/admin.php stages
            $table->string('subject', 200);
            $table->nullableMorphs('submission');                      // the original form record
            $table->string('graph_conversation_id', 255)->nullable()->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
