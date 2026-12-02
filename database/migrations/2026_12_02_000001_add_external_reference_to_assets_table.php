<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('assets', 'external_reference')) {
            return;
        }

        Schema::table('assets', function (Blueprint $table) {
            // The other system's own id for the asset; makes repeated pushes idempotent.
            $table->string('external_reference', 100)->nullable()->unique('uq_assets_external_reference');
            $table->string('source_system', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropUnique('uq_assets_external_reference');
            $table->dropColumn(['external_reference', 'source_system']);
        });
    }
};
