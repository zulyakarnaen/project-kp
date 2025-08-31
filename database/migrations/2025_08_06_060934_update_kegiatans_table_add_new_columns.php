<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            // Cek dan tambahkan kolom yang belum ada
            if (!Schema::hasColumn('kegiatan', 'nama_kegiatan')) {
                $table->string('nama_kegiatan')->nullable()->after('id');
            }
            
            if (!Schema::hasColumn('kegiatan', 'waktu_mulai')) {
                $table->time('waktu_mulai')->nullable()->after('tanggal');
            }
            
            if (!Schema::hasColumn('kegiatan', 'waktu_selesai')) {
                $table->time('waktu_selesai')->nullable()->after('waktu_mulai');
            }
            
            if (!Schema::hasColumn('kegiatan', 'tempat')) {
                $table->string('tempat')->nullable()->after('waktu_selesai');
            }
            
            if (!Schema::hasColumn('kegiatan', 'penanggung_jawab')) {
                $table->string('penanggung_jawab')->nullable()->after('tempat');
            }
            
            if (!Schema::hasColumn('kegiatan', 'daftar_partisipan')) {
                $table->text('daftar_partisipan')->nullable()->after('penanggung_jawab');
            }
            
            if (!Schema::hasColumn('kegiatan', 'jumlah_partisipan')) {
                $table->integer('jumlah_partisipan')->default(0)->after('daftar_partisipan');
            }
            
            if (!Schema::hasColumn('kegiatan', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('jumlah_partisipan');
            }
            
            // Tambahkan kolom foto_kegiatan
            if (!Schema::hasColumn('kegiatan', 'foto_kegiatan')) {
                $table->string('foto_kegiatan')->nullable()->after('keterangan');
            }
            
            // Rename kolom jika diperlukan
            if (Schema::hasColumn('kegiatan', 'nama') && !Schema::hasColumn('kegiatan', 'nama_kegiatan')) {
                $table->renameColumn('nama', 'nama_kegiatan');
            }
            
            if (Schema::hasColumn('kegiatan', 'deskripsi') && !Schema::hasColumn('kegiatan', 'keterangan')) {
                $table->renameColumn('deskripsi', 'keterangan');
            }
        });
    }

    public function down()
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            // Drop kolom yang ditambahkan
            $columns = [
                'waktu_mulai', 
                'waktu_selesai', 
                'tempat', 
                'penanggung_jawab', 
                'daftar_partisipan', 
                'jumlah_partisipan',
                'foto_kegiatan'  // Tambahkan ini
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('kegiatan', $column)) {
                    $table->dropColumn($column);
                }
            }
            
            // Kembalikan nama kolom
            if (Schema::hasColumn('kegiatan', 'nama_kegiatan')) {
                $table->renameColumn('nama_kegiatan', 'nama');
            }
            
            if (Schema::hasColumn('kegiatan', 'keterangan')) {
                $table->renameColumn('keterangan', 'deskripsi');
            }
        });
    }
};