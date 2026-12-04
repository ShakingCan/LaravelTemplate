<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Shared by the auditor (records), president (first validation) and adviser (final validation).
 * Status flow: pending -> president_validated -> validated, or rejected at either review step.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_term_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 10);                       // inflow | outflow
            $table->decimal('amount', 12, 2);
            $table->string('description');
            $table->date('entry_date');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('status', 20)->default('pending');
            $table->foreignId('president_validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('president_validated_at')->nullable();
            $table->foreignId('adviser_validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('adviser_validated_at')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('rejected_at')->nullable();
            $table->string('rejection_reason', 500)->nullable();
            $table->timestamps();

            $table->index(['academic_term_id', 'status', 'entry_date']);
            $table->index(['status', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_entries');
    }
};
