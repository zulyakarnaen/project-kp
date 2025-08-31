<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ManajemenUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('role', 'LIKE', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->get('role'));
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') == 'active' ? 1 : 0);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        // For AJAX search requests
        if ($request->ajax()) {
            return view('manajemen_user.partials.user_table', compact('users'));
        }

        return view('manajemen_user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'Administrator') {
            return redirect()->route('manajemen_user.index')
                           ->with('error', 'Anda tidak memiliki akses untuk menambah user.');
        }

        return view('manajemen_user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'Administrator') {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk menambah user.'
                ], 403);
            }
            
            return redirect()->route('manajemen_user.index')
                           ->with('error', 'Anda tidak memiliki akses untuk menambah user.');
        }

        // Validation rules
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:50|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,Administrator,staff,Staff,operator,Operator,user',
            'is_active' => 'required|boolean'
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'username.unique' => 'Username sudah digunakan.',
            'username.max' => 'Username maksimal 50 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'email.max' => 'Email maksimal 255 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'is_active.required' => 'Status akun wajib dipilih.',
            'is_active.boolean' => 'Status akun tidak valid.'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            // Generate username jika tidak diisi
            $username = $request->username;
            if (empty($username)) {
                $username = $this->generateUsername($request->name);
            }

            // Create user
            $user = User::create([
                'name' => $request->name,
                'username' => $username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_active' => $request->is_active
            ]);

            // Log activity
            \Log::info('New user created', [
                'created_by' => auth()->user()->id,
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_role' => $user->role
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil ditambahkan!'
                ]);
            }

            return redirect()->route('manajemen_user.index')
                           ->with('success', 'User berhasil ditambahkan!');

        } catch (\Exception $e) {
            \Log::error('Error creating user: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menambah user. Silakan coba lagi.'
                ], 500);
            }
            
            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan saat menambah user. Silakan coba lagi.')
                           ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('manajemen_user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'Administrator') {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk mengedit user.'
                ], 403);
            }
            
            return redirect()->route('manajemen_user.index')
                           ->with('error', 'Anda tidak memiliki akses untuk mengedit user.');
        }

        if (request()->ajax()) {
            return response()->json($user);
        }

        return view('manajemen_user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'Administrator') {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk mengedit user.'
                ], 403);
            }
            
            return redirect()->route('manajemen_user.index')
                           ->with('error', 'Anda tidak memiliki akses untuk mengedit user.');
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,Administrator,staff,Staff,operator,Operator,user',
            'is_active' => 'required|boolean',
        ], [
            'name.required' => 'Nama lengkap harus diisi.',
            'username.required' => 'Username harus diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.max' => 'Username maksimal 50 karakter.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.required' => 'Role harus dipilih.',
            'role.in' => 'Role tidak valid.',
        ]);

        // Only update password if provided
        if (!empty($validatedData['password'])) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        } else {
            unset($validatedData['password']);
        }

        try {
            $user->update($validatedData);

            // Log activity
            \Log::info('User updated', [
                'updated_by' => auth()->user()->id,
                'user_id' => $user->id,
                'user_email' => $user->email
            ]);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil diupdate!'
                ]);
            }
            
            return redirect()->route('manajemen_user.index')
                           ->with('success', 'User berhasil diupdate!');
        } catch (\Exception $e) {
            \Log::error('Error updating user: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->withInput()
                        ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user)
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'Administrator') {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk menghapus user.'
                ], 403);
            }
            
            return redirect()->route('manajemen_user.index')
                           ->with('error', 'Anda tidak memiliki akses untuk menghapus user.');
        }

        // Tidak bisa hapus diri sendiri
        if ($user->id === auth()->user()->id) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak dapat menghapus akun sendiri!'
                ], 403);
            }
            
            return redirect()->route('manajemen_user.index')
                           ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        try {
            $userName = $user->name;
            $user->delete();

            \Log::info('User deleted', [
                'deleted_by' => auth()->user()->id,
                'deleted_user' => $userName
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil dihapus!'
                ]);
            }

            return redirect()->route('manajemen_user.index')
                           ->with('success', "User {$userName} berhasil dihapus.");

        } catch (\Exception $e) {
            \Log::error('Error deleting user: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->route('manajemen_user.index')
                           ->with('error', 'Terjadi kesalahan saat menghapus user.');
        }
    }

    /**
     * Generate unique username from name
     */
    private function generateUsername($name)
    {
        // Clean name: lowercase, remove spaces and special chars
        $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
        
        // Limit to 20 characters
        $baseUsername = substr($baseUsername, 0, 20);
        
        $username = $baseUsername;
        $counter = 1;
        
        // Check if username exists, add number if needed
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
            
            // Prevent infinite loop
            if ($counter > 100) {
                $username = $baseUsername . time();
                break;
            }
        }
        
        return $username;
    }

    /**
     * Toggle user status (active/inactive)
     */
    public function toggleStatus(User $user)
    {
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'Administrator') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($user->id === auth()->user()->id) {
            return response()->json(['error' => 'Cannot change own status'], 422);
        }

        try {
            $user->is_active = !$user->is_active;
            $user->save();

            $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

            \Log::info('User status toggled', [
                'toggled_by' => auth()->user()->id,
                'user_id' => $user->id,
                'new_status' => $user->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => "User {$user->name} berhasil {$status}",
                'status' => $user->is_active
            ]);

        } catch (\Exception $e) {
            \Log::error('Error toggling user status: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan'], 500);
        }
    }

    /**
     * Reset user password
     */
    public function resetPassword(User $user)
    {
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'Administrator') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            // Generate random password
            $newPassword = $this->generateRandomPassword();
            
            $user->update([
                'password' => Hash::make($newPassword)
            ]);

            \Log::info('Password reset', [
                'reset_by' => auth()->user()->id,
                'user_id' => $user->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil direset',
                'new_password' => $newPassword
            ]);

        } catch (\Exception $e) {
            \Log::error('Error resetting password: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan'], 500);
        }
    }

    /**
     * Generate random password
     */
    private function generateRandomPassword($length = 8)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password = '';
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[rand(0, strlen($characters) - 1)];
        }
        
        return $password;
    }

    /**
     * Bulk actions for users
     */
    public function bulkAction(Request $request)
    {
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'Administrator') {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access.'
                ], 403);
            }
            
            return redirect()->route('manajemen_user.index')
                           ->with('error', 'Unauthorized access.');
        }

        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid bulk action request.',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                           ->with('error', 'Invalid bulk action request.');
        }

        try {
            $userIds = $request->user_ids;
            $action = $request->action;
            
            // Remove current user from bulk actions
            $userIds = array_diff($userIds, [auth()->user()->id]);
            
            if (empty($userIds)) {
                $message = 'No valid users selected for bulk action.';
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }
                
                return redirect()->back()->with('error', $message);
            }

            $count = 0;
            
            switch ($action) {
                case 'activate':
                    $count = User::whereIn('id', $userIds)->update(['is_active' => true]);
                    $message = "{$count} user(s) berhasil diaktifkan";
                    break;
                    
                case 'deactivate':
                    $count = User::whereIn('id', $userIds)->update(['is_active' => false]);
                    $message = "{$count} user(s) berhasil dinonaktifkan";
                    break;
                    
                case 'delete':
                    $users = User::whereIn('id', $userIds)->get();
                    foreach ($users as $user) {
                        $user->delete();
                        $count++;
                    }
                    $message = "{$count} user(s) berhasil dihapus";
                    break;
            }

            \Log::info('Bulk action performed', [
                'action' => $action,
                'count' => $count,
                'performed_by' => auth()->user()->id
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);
            }

            return redirect()->route('manajemen_user.index')
                           ->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Bulk action error: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat melakukan bulk action.'
                ], 500);
            }
            
            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan saat melakukan bulk action.');
        }
    }

    /**
     * Search users for AJAX requests
     */
    public function search(Request $request)
    {
        $query = User::query();
        
        if ($request->filled('q')) {
            $search = $request->get('q');
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        $users = $query->select('id', 'name', 'username', 'email', 'role', 'is_active')
                      ->limit(10)
                      ->get();
        
        return response()->json($users);
    }
}