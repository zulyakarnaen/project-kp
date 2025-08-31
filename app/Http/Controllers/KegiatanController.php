<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Carbon\Carbon;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Kegiatan::query();

        // Handle search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_kegiatan', 'like', '%' . $search . '%')
                  ->orWhere('tempat', 'like', '%' . $search . '%')
                  ->orWhere('penanggung_jawab', 'like', '%' . $search . '%')
                  ->orWhere('keterangan', 'like', '%' . $search . '%');
            });
        }

        // Order by date (newest first)
        $kegiatans = $query->orderBy('tanggal', 'desc')
                          ->paginate(10);

        // Count kegiatan bulan ini
        $kegiatanBulanIni = Kegiatan::whereMonth('tanggal', Carbon::now()->month)
                                   ->whereYear('tanggal', Carbon::now()->year)
                                   ->count();

            return view('kegiatan.index', compact('kegiatans', 'kegiatanBulanIni'));
        } catch (\Exception $e) {
            // Jika tabel belum ada
            if (strpos($e->getMessage(), "doesn't exist") !== false) {
                return redirect()->back()->with('error', 'Tabel kegiatan belum ada. Silakan jalankan migration terlebih dahulu: php artisan migrate');
            }
            
            throw $e;
        }
    }

    public function create()
    {
        return view('kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'tempat' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
            'daftar_partisipan' => 'nullable|string',
            'jumlah_partisipan' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string',
            'foto_kegiatan' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        // Hitung jumlah partisipan (jika ada)
        $jumlah_partisipan = 0;
        if (!empty($validated['daftar_partisipan'])) {
            $partisipan = array_filter(array_map('trim', explode(',', $validated['daftar_partisipan'])));
            $jumlah_partisipan = count($partisipan);
        }

        if ($request->hasFile('foto_kegiatan')) {
            $fotoPath = $request->file('foto_kegiatan')->store('kegiatan-photos', 'public');
            // Pastikan $fotoPath disimpan ke database
        }
        $validated['jumlah_partisipan'] = $jumlah_partisipan;

        Kegiatan::create($request->all());

        return redirect()->route('kegiatan.index')
                        ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('kegiatan.show', compact('kegiatan'));
    }

    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'tempat' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
            'daftar_partisipan' => 'nullable|string',
            'jumlah_partisipan' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string',
            'foto_kegiatan' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->update($request->all());

        return redirect()->route('kegiatan.index')
                        ->with('success', 'Kegiatan berhasil diupdate.');
    }

    public function destroy($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->delete();

        return redirect()->route('kegiatan.index')
                        ->with('success', 'Kegiatan berhasil dihapus.');
    }
}