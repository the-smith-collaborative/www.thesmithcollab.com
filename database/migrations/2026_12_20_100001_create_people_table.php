<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Everyone who has written in. "kind" is set when staff save them as a customer or intern.
    public function up(): void
    {
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 190)->unique();
            $table->string('organization', 160)->nullable();
            $table->string('kind', 20)->nullable()->index();   // customer | intern
            $table->string('status', 30)->nullable();           // see config/admin.php person_statuses
            $table->string('source', 40)->nullable();           // contact_form | internship_form | manual
            $table->timestamp('saved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
