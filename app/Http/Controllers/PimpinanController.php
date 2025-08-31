<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PimpinanController extends Controller
{
    public function index()
    {
        // Contoh data dummy
        $jadwal = []; // Data bisa dari model Jadwal, misal: Jadwal::all();
        $kegiatan = [];
        $menu = [];

        return view('dashboard.pimpinan.index', compact('jadwal', 'kegiatan', 'menu'));
    }
}
