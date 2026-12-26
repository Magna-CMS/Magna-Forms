<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Optional submission retention. Null means keep forever (the behaviour
 * before this column existed); a number of days lets forms:prune delete
 * older submissions.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forms_forms', function (Blueprint $table): void {
            $table->unsignedSmallInteger('retention_days')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('forms_forms', function (Blueprint $table): void {
            $table->dropColumn('retention_days');
        });
    }
};
