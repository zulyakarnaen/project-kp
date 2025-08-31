<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // TAMBAHKAN INI

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $user = Auth::user(); // Sekarang Auth:: bisa digunakan

        if ($user->role === 'admin') {
            return redirect()->route('dashboard.admin');
        } elseif ($user->role === 'pimpinan') {
            return redirect()->route('dashboard.pimpinan');
        }

        // Jika role tidak dikenali, tetap di home
        return view('home');
    }
}