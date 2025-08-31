<?php

namespace App\Http\Controllers;

use App\Models\MenuHarian;
use Illuminate\Http\Request;

class MenuHarianController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuHarian::query();

        // filter by search
        if ($request->search) {
            $query->where('menu', 'like', "%{$request->search}%")
                ->orWhere('informasi_gizi', 'like', "%{$request->search}%");
        }

        // filter by sasaran
        if ($request->sasaran) {
            $query->where('sasaran', $request->sasaran);
        }

        $menuHarians = $query->orderBy('tanggal', 'desc')->paginate(10);

        // hitung summary
        $count3B = MenuHarian::where('sasaran', '3B')->count();
        $countAnak = MenuHarian::where('sasaran', 'Anak Sekolah')->count();

        return view('menu_harian.index', compact('menuHarians', 'count3B', 'countAnak'));
    }

    public function create()
    {
        return view('menu_harian.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([  // 👈 Tambah = untuk assign ke variable
            'tanggal' => 'required|date',
            'menu' => 'required',
            'informasi_gizi' => 'required|string',
            'deskripsi_resep' => 'required|string',
            'sasaran' => 'required|string',
        ]);

        // Auto generate hari dari tanggal
        $validated['hari'] = \Carbon\Carbon::parse($validated['tanggal'])->locale('id')->dayName;

        MenuHarian::create($validated);

        return redirect()->route('menu-harian.index')->with('success', 'Menu harian berhasil ditambahkan.');
    }

    public function edit(MenuHarian $menuHarian)
    {
        return view('menu_harian.edit', compact('menuHarian'));
    }

    public function update(Request $request, $id)
    {
        $menu = MenuHarian::findOrFail($id);
        $menu->update([
            'tanggal' => $request->tanggal,
            'menu' => $request->menu,
            'informasi_gizi' => $request->informasi_gizi,
            'deskripsi_resep' => $request->deskripsi_resep,
            'sasaran' => $request->sasaran,
        ]);

    return redirect()->route('menu-harian.index')->with('success', 'Data menu harian berhasil diperbarui.');
    }


    public function destroy(MenuHarian $menuHarian)
    {
        $menuHarian->delete();

        return redirect()->route('menu-harian.index')->with('success', 'Menu harian berhasil dihapus.');
    }
}
