<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('person_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 20);
            $table->string('status', 30)->nullable();
            $table->timestamp('saved_at')->nullable();
            $table->timestamps();
            $table->unique(['person_id', 'kind']);
        });

        DB::table('people')->whereNotNull('kind')->orderBy('id')->chunkById(200, function ($people) {
            $rows = $people->map(fn ($person) => [
                'person_id' => $person->id, 'kind' => $person->kind, 'status' => $person->status,
                'saved_at' => $person->saved_at, 'created_at' => now(), 'updated_at' => now(),
            ])->all();
            DB::table('person_roles')->insert($rows);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('person_roles');
    }
};
