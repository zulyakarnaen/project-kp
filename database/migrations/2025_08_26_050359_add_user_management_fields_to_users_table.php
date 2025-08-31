<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom username tanpa constraint unique dulu
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->after('name');
            }
            
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['Administrator', 'Staff', 'Operator'])
                      ->default('Staff')
                      ->after('email');
            }
            
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
            
            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('is_active');
            }
        });

        // Setelah kolom ditambahkan, kita update data yang kosong
        $this->updateExistingUserData();

        // Kemudian baru tambahkan constraint unique dan not null
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                // Ubah kolom menjadi not null dan unique
                $table->string('username')->nullable(false)->unique()->change();
            }
        });
    }

    /**
     * Update existing user data
     */
    private function updateExistingUserData()
    {
        // Update users yang username-nya kosong atau null
        $users = DB::table('users')
                   ->whereNull('username')
                   ->orWhere('username', '')
                   ->get();

        foreach ($users as $user) {
            // Generate username dari email atau nama
            $baseUsername = $this->generateUsernameFromEmail($user->email);
            $username = $this->ensureUniqueUsername($baseUsername);
            
            DB::table('users')
              ->where('id', $user->id)
              ->update(['username' => $username]);
        }

        // Handle duplicate usernames
        $this->handleDuplicateUsernames();
    }

    /**
     * Generate username dari email
     */
    private function generateUsernameFromEmail($email)
    {
        return strtolower(explode('@', $email)[0]);
    }

    /**
     * Ensure username is unique
     */
    private function ensureUniqueUsername($baseUsername, $counter = 0)
    {
        $username = $counter === 0 ? $baseUsername : $baseUsername . $counter;
        
        $exists = DB::table('users')
                    ->where('username', $username)
                    ->exists();
        
        if ($exists) {
            return $this->ensureUniqueUsername($baseUsername, $counter + 1);
        }
        
        return $username;
    }

    /**
     * Handle duplicate usernames
     */
    private function handleDuplicateUsernames()
    {
        // Find duplicate usernames
        $duplicates = DB::table('users')
                        ->select('username', DB::raw('COUNT(*) as count'))
                        ->groupBy('username')
                        ->having('count', '>', 1)
                        ->get();

        foreach ($duplicates as $duplicate) {
            $users = DB::table('users')
                       ->where('username', $duplicate->username)
                       ->orderBy('id')
                       ->get();

            // Keep first user, update others
            foreach ($users as $index => $user) {
                if ($index > 0) {
                    $newUsername = $this->ensureUniqueUsername($duplicate->username . '_' . $user->id);
                    DB::table('users')
                      ->where('id', $user->id)
                      ->update(['username' => $newUsername]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropUnique(['username']);
                $table->dropColumn('username');
            }
            
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
            
            if (Schema::hasColumn('users', 'last_login_at')) {
                $table->dropColumn('last_login_at');
            }
        });
    }
};