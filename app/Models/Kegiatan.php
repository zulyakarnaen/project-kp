<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Kegiatan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'kegiatan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_kegiatan',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'tempat',
        'penanggung_jawab',
        'daftar_partisipan',
        'jumlah_partisipan',
        'keterangan',
        'foto_kegiatan',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal' => 'date',
        'waktu_mulai' => 'datetime:H:i',
        'waktu_selesai' => 'datetime:H:i',
        'jumlah_partisipan' => 'integer',
    ];

    /**
     * Get the photo URL attribute
     *
     * @return string|null
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto_kegiatan) {
            return asset('storage/kegiatan/' . $this->foto_kegiatan);
        }
        return null;
    }

    /**
     * Get participants as array
     *
     * @return array
     */
    public function getPartisipanArrayAttribute()
    {
        if ($this->daftar_partisipan) {
            return array_filter(array_map('trim', explode(',', $this->daftar_partisipan)));
        }
        return [];
    }

    /**
     * Get actual participants count
     *
     * @return int
     */
    public function getActualPartisipanCountAttribute()
    {
        return count($this->partisipan_array);
    }

    /**
     * Get display participants count (from actual count or manual input)
     *
     * @return int
     */
    public function getDisplayPartisipanCountAttribute()
    {
        $actualCount = $this->actual_partisipan_count;
        return $actualCount > 0 ? $actualCount : ($this->jumlah_partisipan ?? 0);
    }

    /**
     * Check if activity has photo
     *
     * @return bool
     */
    public function hasFoto()
    {
        return !empty($this->foto_kegiatan) && file_exists(storage_path('app/public/kegiatan/' . $this->foto_kegiatan));
    }

    /**
     * Format tanggal Indonesia
     *
     * @return string
     */
    public function getTanggalFormattedAttribute()
    {
        return Carbon::parse($this->tanggal)->locale('id')->translatedFormat('d F Y');
    }

    /**
     * Format hari Indonesia
     *
     * @return string
     */
    public function getHariAttribute()
    {
        return Carbon::parse($this->tanggal)->locale('id')->dayName;
    }

    /**
     * Format waktu
     *
     * @return string
     */
    public function getWaktuFormattedAttribute()
    {
        $mulai = Carbon::parse($this->waktu_mulai)->format('H:i');
        $selesai = Carbon::parse($this->waktu_selesai)->format('H:i');
        return $mulai . ' - ' . $selesai;
    }

    /**
     * Scope untuk kegiatan bulan ini
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBulanIni($query)
    {
        return $query->whereMonth('tanggal', Carbon::now()->month)
                    ->whereYear('tanggal', Carbon::now()->year);
    }

    /**
     * Scope untuk kegiatan mendatang
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeMendatang($query)
    {
        return $query->where('tanggal', '>=', Carbon::today());
    }

    /**
     * Scope untuk pencarian
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nama_kegiatan', 'like', '%' . $search . '%')
              ->orWhere('tempat', 'like', '%' . $search . '%')
              ->orWhere('penanggung_jawab', 'like', '%' . $search . '%')
              ->orWhere('keterangan', 'like', '%' . $search . '%');
        });
    }

    // Accessor for formatted date
    public function getFormattedDateAttribute()
    {
        return $this->tanggal ? $this->tanggal->format('d/m/Y') : '';
    }
    
    // Accessor for formatted time range
    public function getTimeRangeAttribute()
    {
        if ($this->waktu_mulai && $this->waktu_selesai) {
            return $this->waktu_mulai->format('H:i') . ' - ' . $this->waktu_selesai->format('H:i');
        }
        return '';
    }
    
    // Scope untuk filter berdasarkan periode
    public function scopeFilterByPeriod($query, $start, $end)
    {
        return $query->whereBetween('tanggal', [$start, $end]);
    }
    
    // Scope untuk kegiatan hari ini
    public function scopeToday($query)
    {
        return $query->whereDate('tanggal', Carbon::today());
    }
}