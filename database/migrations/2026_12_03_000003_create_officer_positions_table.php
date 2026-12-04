<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officer_positions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100)->unique();
            $table->unsignedSmallInteger('sort_order')->default(100);   // 1 = top of the org chart
            $table->string('system_role', 20)->default('Officer');      // value written to member_profiles.roles
            $table->unsignedTinyInteger('max_holders')->default(1);
            $table->text('responsibilities')->nullable();               // FR-014
            $table->text('eligibility')->nullable();                    // FR-014, from the bylaws
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('officer_positions');
    }
};
