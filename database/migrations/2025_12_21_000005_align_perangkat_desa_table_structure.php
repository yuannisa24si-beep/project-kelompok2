<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fix perangkat_desa table structure to match d.sql
     */
    public function up(): void
    {
        if (Schema::hasTable('perangkat_desa')) {
            Schema::table('perangkat_desa', function (Blueprint $table) {
                // Add foto column if missing
                if (!Schema::hasColumn('perangkat_desa', 'foto')) {
                    $table->string('foto', 255)->nullable()->after('periode_selesai');
                }
            });

            // Check and add unique constraints using raw SQL to avoid duplicates
            $constraints = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'perangkat_desa' 
                AND CONSTRAINT_TYPE = 'UNIQUE'
            ");
            
            $existingConstraints = collect($constraints)->pluck('CONSTRAINT_NAME')->toArray();
            
            if (!in_array('perangkat_desa_nip_unique', $existingConstraints)) {
                DB::statement('ALTER TABLE perangkat_desa ADD UNIQUE KEY perangkat_desa_nip_unique (nip)');
            }
            
            if (!in_array('perangkat_desa_kontak_unique', $existingConstraints)) {
                DB::statement('ALTER TABLE perangkat_desa ADD UNIQUE KEY perangkat_desa_kontak_unique (kontak)');
            }

            // Fix foreign key to use correct table (wargas)
            Schema::table('perangkat_desa', function (Blueprint $table) {
                try {
                    $table->dropForeign(['warga_id']);
                } catch (\Exception $e) {
                    // FK might not exist or have different name
                }

                $table->foreign('warga_id')
                    ->references('warga_id')
                    ->on('wargas')
                    ->onDelete('cascade');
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
