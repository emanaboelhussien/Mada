<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('opportunities', function (Blueprint $table) {
            if (!Schema::hasColumn('opportunities', 'description')) {
                $table->text('description')->nullable()->after('status');
            }
            if (!Schema::hasColumn('opportunities', 'requirements')) {
                $table->text('requirements')->nullable()->after('description');
            }
            if (!Schema::hasColumn('opportunities', 'apply_url')) {
                $table->string('apply_url', 500)->nullable()->after('requirements');
            }
        });
    }

    public function down(): void
    {
        Schema::table('opportunities', function (Blueprint $table) {
            $table->dropColumn(['description', 'requirements', 'apply_url']);
        });
    }
};