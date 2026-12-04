<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** FR-016: lets existing records be tied to a term. Nullable, so old rows stay valid. */
return new class extends Migration
{
    private array $tables = ['events', 'announcements', 'documents'];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('academic_term_id')->nullable()
                    ->constrained('academic_terms')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropConstrainedForeignId('academic_term_id');
            });
        }
    }
};
