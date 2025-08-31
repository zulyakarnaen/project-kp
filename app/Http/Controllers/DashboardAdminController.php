<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $data = [
            'total_jadwal' => 0, // nanti bisa diambil dari database
            'total_kegiatan' => 0,
            'menu_hari_ini' => 0,
        ];

        $user = Auth::user();
        
        // Cek role di controller
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized - Admin access only');
        }

        return view('dashboard.admin', compact('data'));
    }
}