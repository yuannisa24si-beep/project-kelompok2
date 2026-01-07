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
        Schema::create('rw', function (Blueprint $table) {
            $table->id('rw_id');
            $table->string('nomor_rw', 10)->unique();
            $table->unsignedBigInteger('ketua_rw_warga_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Foreign key
            $table->foreign('ketua_rw_warga_id')
                ->references('warga_id')
                ->on('wargas')
                ->onDelete('set null');

            // Index
            $table->index('ketua_rw_warga_id', 'rw_ketua_rw_warga_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rw');
    }
};
