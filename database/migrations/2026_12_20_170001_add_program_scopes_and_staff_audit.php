<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->string('kind', 20)->default('program');
            $table->boolean('is_active')->default(true);
            $table->boolean('contact_enabled')->default(true);
            $table->boolean('internship_enabled')->default(true);
            $table->timestamps();
        });

        DB::table('programs')->insert([
            'id' => 1,
            'name' => 'General',
            'slug' => 'general',
            'kind' => 'program',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::create('program_staff', function (Blueprint $table) {
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('email', 190);
            $table->primary(['program_id', 'email']);
        });

        foreach (['people', 'conversations', 'contact_submissions', 'intern_interests'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('program_id')->default(1)->constrained()->restrictOnDelete();
            });
        }

        Schema::table('people', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->unique(['program_id', 'email']);
        });

        // No conversation foreign key: an audit entry survives approved deletion.
        Schema::create('staff_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event', 60);
            $table->string('entity_type', 50);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_audits');
        Schema::table('people', function (Blueprint $table) {
            $table->dropUnique(['program_id', 'email']);
            $table->unique(['email']);
        });
        foreach (['people', 'conversations', 'contact_submissions', 'intern_interests'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropConstrainedForeignId('program_id'));
        }
        Schema::dropIfExists('program_staff');
        Schema::dropIfExists('programs');
    }
};
