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
        Schema::table('lembaga_desa', function (Blueprint $table) {
            // Fields already exist in the original migration, so we'll skip adding them
            // $table->text('deskripsi')->nullable()->after('nama_lembaga');
            // $table->string('kontak')->nullable()->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lembaga_desa', function (Blueprint $table) {
            // $table->dropColumn(['deskripsi', 'kontak']);
        });
    }
};