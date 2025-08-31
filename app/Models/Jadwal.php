<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';
    protected $primaryKey = 'id';
    protected $fillable = [
        'hari_tanggal',
        'waktu',
        'divisi',
        'nama_petugas',
        'kegiatan_harian'
    ];

    protected $casts = [
        'hari_tanggal' => 'date',
        //'waktu' => 'datetime:H:i',//
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Scope untuk filter hari ini
    public function scopeToday($query)
    {
        return $query->whereDate('hari_tanggal', today());
    }

    // Scope untuk filter minggu ini
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('hari_tanggal', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    // Scope untuk filter bulan ini
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('hari_tanggal', now()->month)
                    ->whereYear('hari_tanggal', now()->year);
    }

    // Scope untuk filter custom date range
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('hari_tanggal', [$startDate, $endDate]);
    }
}