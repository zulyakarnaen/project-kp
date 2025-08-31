<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;

class JadwalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $jadwals = Jadwal::when($search, function($query, $search) {
            return $query->where('hari_tanggal', 'like', "%{$search}%")
                        ->orWhere('waktu', 'like', "%{$search}%")
                        ->orWhere('divisi', 'like', "%{$search}%")
                        ->orWhere('nama_petugas', 'like', "%{$search}%")
                        ->orWhere('kegiatan_harian', 'like', "%{$search}%");
        })->orderBy('hari_tanggal', 'desc')->get();
        
        $user = Auth::user();
        
        return view('jadwal.index', compact('jadwals', 'user', 'search'));
    }

    public function create()
    {
        // Hanya admin yang bisa create
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized - Admin only');
        }
        
        return view('jadwal.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized - Admin only');
        }
        
        $validated = $request->validate([
            'hari_tanggal' => 'required|date',
            'waktu' => 'required|regex:/^[0-9]{1,2}:[0-9]{2}(-[0-9]{1,2}:[0-9]{2})?$/',
            'divisi' => 'required',
            'nama_petugas' => 'required',
            'kegiatan_harian' => 'required',
        ]);

        try {
            $jadwal = Jadwal::create([
                'hari_tanggal' => $validated['hari_tanggal'],
                'waktu' => $validated['waktu'],
                'divisi' => $validated['divisi'],
                'nama_petugas' => $validated['nama_petugas'],   // Atau isi keduanya dengan nilai sama
                'kegiatan_harian' => $validated['kegiatan_harian'],
            ]);
            
            return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan');
            
        } catch (\Exception $e) {
            dd('Error:', $e->getMessage());
        }
    }

    public function edit($id)
    {
        // Hanya admin yang bisa edit
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized - Admin only');
        }
        
        $jadwal = Jadwal::findOrFail($id);
        return view('jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized - Admin only');
        }
        
        $validated = $request->validate([
            'hari_tanggal' => 'required|date',
            'waktu' => 'required|regex:/^[0-9]{1,2}:[0-9]{2}(-[0-9]{1,2}:[0-9]{2})?$/',
            'divisi' => 'required',
            'nama_petugas' => 'required',
            'kegiatan_harian' => 'required',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update([
            'hari_tanggal' => $validated['hari_tanggal'],
            'waktu' => $validated['waktu'],
            'nama_petugas' => $validated['nama_petugas'],
            'divisi' => $validated['divisi'],
            'kegiatan_harian' => $validated['kegiatan_harian'],
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diupdate');
    }

    public function destroy($id)
    {
        // Hanya admin yang bisa delete
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized - Admin only');
        }
        
        try {
            $jadwal = Jadwal::findOrFail($id);
            $jadwal->delete();
            
            return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus');
            
        } catch (\Exception $e) {
            return redirect()->route('jadwal.index')->with('error', 'Gagal menghapus jadwal: ' . $e->getMessage());
        }
    }
}