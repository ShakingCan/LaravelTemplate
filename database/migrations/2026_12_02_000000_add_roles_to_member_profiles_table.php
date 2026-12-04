<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The original create_member_profiles migration never created `roles`, although the
 * app reads it everywhere. Guarded, so it does nothing where the column already exists.
 * Dated before the birthdate/student_status migration, which positions a column after `roles`.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('member_profiles', 'roles')) {
            Schema::table('member_profiles', function (Blueprint $table) {
                $table->string('roles', 50)->nullable()->default('Student')->after('bio');
            });
        }
    }

    public function down(): void
    {
        // Left in place on purpose: other code depends on this column.
    }
};
