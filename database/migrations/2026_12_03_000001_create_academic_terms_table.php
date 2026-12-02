<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_terms', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year', 9);          // e.g. 2026-2027
            $table->string('name', 60);                  // e.g. 1st Semester
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('is_active')->default(false); // only one row may be true (enforced in controller)
            $table->timestamps();

            $table->unique(['academic_year', 'name']);
            $table->index(['starts_on', 'ends_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_terms');
    }
};
