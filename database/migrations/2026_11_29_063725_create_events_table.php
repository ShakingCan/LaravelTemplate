<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable(); // e.g., TECH-SUMMIT-24
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->default('General'); // Technical Skills, Constitutional, etc.
            $table->string('status')->default('upcoming'); // upcoming, active, completed, draft
            $table->boolean('is_featured')->default(false);
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('venue')->nullable();
            $table->unsignedInteger('capacity')->default(100);
            $table->unsignedInteger('registered_count')->default(0);
            $table->string('organizer_name')->nullable();
            $table->string('organizer_role')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};