<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'university')) {
                $table->string('university')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'major')) {
                $table->string('major')->nullable()->after('university');
            }
            if (!Schema::hasColumn('users', 'level')) {
                $table->string('level')->nullable()->after('major');
            }
            if (!Schema::hasColumn('users', 'is_public')) {
                $table->boolean('is_public')->default(true)->after('level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = ['university', 'major', 'level', 'is_public'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};