<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;
use Carbon\Carbon;

class DashboardPegawaiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        // Cek role di controller
        if ($user->role !== 'pegawai') {
            abort(403, 'Unauthorized - Pegawai access only');
        }

        $today = Carbon::today()->toDateString();  
        $userName = auth()->user()->name;  

        $jadwal = Jadwal::whereDate('hari_tanggal', $today)  
            ->where('nama_petugas', $userName)  
            ->get();

        return view('dashboard.pegawai', compact('jadwal'));
    }

    // Tambahan method untuk DashboardPimpinanController.php

    /**
     * Show all jadwal (view only)
     */
    public function jadwal()
    {
        // Ambil data jadwal dari model (sesuaikan dengan model yang ada)
        // $jadwals = Jadwal::latest()->paginate(10);
        $jadwals = []; // Temporary empty array
        
        return view('pimpinan.jadwal.index', [
            'jadwals' => $jadwals,
            'title' => 'Daftar Jadwal',
            'readonly' => true // Flag untuk view only
        ]);
    }

    /**
     * Show specific jadwal (view only)
     */
    public function showJadwal($id)
    {
        // $jadwal = Jadwal::findOrFail($id);
        $jadwal = null; // Temporary null
        
        return view('pimpinan.jadwal.show', [
            'jadwal' => $jadwal,
            'title' => 'Detail Jadwal',
            'readonly' => true
        ]);
    }

    /**
     * Show all kegiatan (view only)
     */
    public function kegiatan()
    {
        // $kegiatans = Kegiatan::latest()->paginate(10);
        $kegiatans = [];
        
        return view('pimpinan.kegiatan.index', [
            'kegiatans' => $kegiatans,
            'title' => 'Daftar Kegiatan',
            'readonly' => true
        ]);
    }

    /**
     * Show specific kegiatan (view only)
     */
    public function showKegiatan($id)
    {
        // $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan = null;
        
        return view('pimpinan.kegiatan.show', [
            'kegiatan' => $kegiatan,
            'title' => 'Detail Kegiatan',
            'readonly' => true
        ]);
    }

    /**
     * Show all menu harian (view only)
     */
    public function menuHarian()
    {
        // $menuHarians = MenuHarian::latest()->paginate(10);
        $menuHarians = [];
        
        return view('pimpinan.menu-harian.index', [
            'menuHarians' => $menuHarians,
            'title' => 'Daftar Menu Harian',
            'readonly' => true
        ]);
    }

    /**
     * Show specific menu harian (view only)
     */
    public function showMenuHarian($id)
    {
        // $menuHarian = MenuHarian::findOrFail($id);
        $menuHarian = null;
        
        return view('pimpinan.menu-harian.show', [
            'menuHarian' => $menuHarian,
            'title' => 'Detail Menu Harian',
            'readonly' => true
        ]);
    }

    /**
     * Show laporan (view only)
     */
    public function laporan()
    {
        // Data laporan/statistik
        $data = [
            'totalJadwal' => 0, // Count from model
            'totalKegiatan' => 0, // Count from model
            'totalMenuHarian' => 0, // Count from model
            'statistik' => [], // Statistical data
        ];
        
        return view('pimpinan.laporan.index', [
            'data' => $data,
            'title' => 'Laporan',
            'readonly' => true
        ]);
    }
}