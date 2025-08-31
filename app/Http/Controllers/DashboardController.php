<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Ambil statistik
        $totalJadwal = Jadwal::count();
        $jadwalHariIni = Jadwal::whereDate('hari_tanggal', today())->count();
        $totalPetugas = Jadwal::distinct('nama_petugas')->count('nama_petugas');
        $totalDivisi = Jadwal::distinct('divisi')->count('divisi');
        
        // Ambil jadwal hari ini untuk ditampilkan
        $jadwalHariIniList = Jadwal::whereDate('hari_tanggal', today())
                                  ->orderBy('waktu', 'asc')
                                  ->take(5)
                                  ->get();

        return view('dashboard', compact(
            'totalJadwal', 
            'jadwalHariIni', 
            'totalPetugas', 
            'totalDivisi',
            'jadwalHariIniList'
        ));
    }
}