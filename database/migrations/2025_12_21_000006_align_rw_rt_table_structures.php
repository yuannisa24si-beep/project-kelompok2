<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fix RW and RT table structures to match d.sql
     */
    public function up(): void
    {
        // Fix RW table
        if (Schema::hasTable('rw')) {
            // Check and add unique constraint using raw SQL
            $constraints = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'rw' 
                AND CONSTRAINT_TYPE = 'UNIQUE'
            ");
            
            $existingConstraints = collect($constraints)->pluck('CONSTRAINT_NAME')->toArray();
            
            if (!in_array('rw_nomor_rw_unique', $existingConstraints)) {
                DB::statement('ALTER TABLE rw ADD UNIQUE KEY rw_nomor_rw_unique (nomor_rw)');
            }

            Schema::table('rw', function (Blueprint $table) {
                // Make ketua_rw_warga_id nullable
                if (Schema::hasColumn('rw', 'ketua_rw_warga_id')) {
                    $table->unsignedBigInteger('ketua_rw_warga_id')->nullable()->change();
                }

                // Fix foreign key to use correct table (wargas)
                try {
                    $table->dropForeign(['ketua_rw_warga_id']);
                } catch (\Exception $e) {
                    // FK might not exist or have different name
                }

                $table->foreign('ketua_rw_warga_id')
                    ->references('warga_id')
                    ->on('wargas')
                    ->onDelete('set null');
            });
        }

        // Fix RT table
        if (Schema::hasTable('rt')) {
            // Check and add unique constraint using raw SQL
            $constraints = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'rt' 
                AND CONSTRAINT_TYPE = 'UNIQUE'
            ");
            
            $existingConstraints = collect($constraints)->pluck('CONSTRAINT_NAME')->toArray();
            
            if (!in_array('rt_rw_id_nomor_rt_unique', $existingConstraints)) {
                DB::statement('ALTER TABLE rt ADD UNIQUE KEY rt_rw_id_nomor_rt_unique (rw_id, nomor_rt)');
            }

            Schema::table('rt', function (Blueprint $table) {
                // Make ketua_rt_warga_id nullable
                if (Schema::hasColumn('rt', 'ketua_rt_warga_id')) {
                    $table->unsignedBigInteger('ketua_rt_warga_id')->nullable()->change();
                }

                // Fix foreign keys
                try {
                    $table->dropForeign(['rw_id']);
                } catch (\Exception $e) {
                    // FK might not exist or have different name
                }
                try {
                    $table->dropForeign(['ketua_rt_warga_id']);
                } catch (\Exception $e) {
                    // FK might not exist or have different name
                }

                $table->foreign('rw_id')
                    ->references('rw_id')
                    ->on('rw')
                    ->onDelete('cascade');

                $table->foreign('ketua_rt_warga_id')
                    ->references('warga_id')
                    ->on('wargas')
                    ->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert would be complex, but for safety we don't drop
    }
};
