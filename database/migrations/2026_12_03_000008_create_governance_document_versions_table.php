<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        Schema::create('governance_document_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('governance_document_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version_no');
            $table->string('file_path');
            $table->string('original_name');
            $table->unsignedBigInteger('file_size');
            $table->string('change_notes', 500)->nullable();
            $table->date('effective_on')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['governance_document_id', 'version_no'], 'gov_doc_ver_doc_id_ver_no_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('governance_document_versions');
    }
};
