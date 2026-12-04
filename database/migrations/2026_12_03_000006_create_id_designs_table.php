<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Status flow: pending_president -> pending_adviser -> active (old active becomes retired),
 * or rejected at either review step. Pending designs never replace the active one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('id_designs', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('front_path');
            $table->string('back_path');
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('status', 20)->default('pending_president')->index();
            $table->foreignId('president_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('president_approved_at')->nullable();
            $table->foreignId('adviser_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('adviser_approved_at')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('rejected_at')->nullable();
            $table->string('rejection_reason', 500)->nullable();
            $table->dateTime('activated_at')->nullable();
            $table->dateTime('retired_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('id_designs');
    }
};
