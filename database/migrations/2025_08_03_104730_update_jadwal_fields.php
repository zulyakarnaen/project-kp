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
    Schema::table('jadwal', function (Blueprint $table) {
        // Rename jika sebelumnya misal: tanggal => hari_tanggal
        $table->renameColumn('tanggal', 'hari_tanggal');

        // Tambah kolom jika belum ada
        if (!Schema::hasColumn('jadwal', 'divisi')) {
            $table->string('divisi')->nullable();
        }

        if (!Schema::hasColumn('jadwal', 'nama_petugas')) {
            $table->string('nama_petugas')->nullable();
        }

        if (!Schema::hasColumn('jadwal', 'kegiatan_harian')) {
            $table->text('kegiatan_harian')->nullable();
        }
    });
}

public function down(): void
{
    Schema::table('jadwal', function (Blueprint $table) {
        $table->renameColumn('hari_tanggal', 'tanggal');
        $table->dropColumn(['divisi', 'nama_petugas', 'kegiatan_harian']);
    });
}

};
