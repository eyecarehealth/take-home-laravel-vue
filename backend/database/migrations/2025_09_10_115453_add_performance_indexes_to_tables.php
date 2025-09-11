<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            // Add index for group column - frequently used for grouping
            $table->index('group', 'exams_group_index');
            
            // Add index for name column - potentially used for searches  
            $table->index('name', 'exams_name_index');
            
            // Add composite index for commonly queried fields together
            $table->index(['group', 'laterality'], 'exams_group_laterality_index');
        });

        Schema::table('packages', function (Blueprint $table) {
            // Add index for name column - potentially used for searches
            $table->index('name', 'packages_name_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropIndex('exams_group_index');
            $table->dropIndex('exams_name_index');
            $table->dropIndex('exams_group_laterality_index');
        });

        Schema::table('packages', function (Blueprint $table) {
            $table->dropIndex('packages_name_index');
        });
    }
};
