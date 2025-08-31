<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     * This will be overridden by redirectTo() method
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Override method authenticated() dari trait AuthenticatesUsers
     * Method ini dipanggil setelah user berhasil login
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        // Update last_login_at setelah user berhasil login
        $user->update([
            'last_login_at' => Carbon::now('Asia/Jakarta')
        ]);

        // Optional: Log aktivitas login
        \Log::info('User logged in', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        // Return null agar proses redirect normal tetap berjalan
        return null;
    }

    /**
     * Override redirectTo method untuk role-based redirect
     * Method ini dipanggil oleh trait AuthenticatesUsers
     */
    public function redirectTo()
    {
        $user = Auth::user();
        
        switch ($user->role) {
            case 'admin':
                return route('dashboard.admin');
            case 'pimpinan':
                return route('dashboard.pimpinan');
            case 'pegawai':
                return route('dashboard.pegawai');
            default:
                return '/dashboard';
        }
    }

    /**
     * Alternative method jika redirectTo() tidak bekerja dengan baik
     * Uncomment method ini dan comment method redirectTo() jika diperlukan
     */
    /*
    protected function sendLoginResponse(Request $request)
    {
        $request->session()->regenerate();

        $this->clearLoginAttempts($request);

        $user = Auth::user();
        
        // Redirect berdasarkan role
        switch ($user->role) {
            case 'admin':
                return redirect()->route('dashboard.admin');
            case 'pimpinan':
                return redirect()->route('dashboard.pimpinan');
            case 'pegawai':
                return redirect()->route('dashboard.pegawai');
            default:
                return redirect()->intended($this->redirectPath());
        }
    }
    */
}