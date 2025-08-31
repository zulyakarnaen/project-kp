<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
        'password' => 'hashed', // Laravel 10+
    ];

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for users by role
     */
    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Get status attribute
     */
    public function getStatusAttribute()
    {
        return $this->is_active ? 'Aktif' : 'Nonaktif';
    }

    /**
     * Get status class attribute for badge
     */
    public function getStatusClassAttribute()
    {
        return $this->is_active ? 'status-active' : 'status-inactive';
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin()
    {
        $this->update([
            'last_login_at' => now()
        ]);
    }

    /**
     * Check if user is administrator
     */
    public function isAdministrator()
    {
        return $this->role === 'Administrator';
    }

    /**
     * Check if user is staff
     */
    public function isStaff()
    {
        return $this->role === 'Staff';
    }

    /**
     * Check if user is operator
     */
    public function isOperator()
    {
        return $this->role === 'Operator';
    }

    /**
     * Get users by role
     */
    public static function getByRole($role)
    {
        return self::where('role', $role)->where('is_active', true)->get();
    }

    /**
     * Get all administrators
     */
    public static function administrators()
    {
        return self::getByRole('Administrator');
    }

    /**
     * Get all staff
     */
    public static function staff()
    {
        return self::getByRole('Staff');
    }

    /**
     * Get all operators
     */
    public static function operators()
    {
        return self::getByRole('Operator');
    }

    // === TAMBAHAN BARU UNTUK TIMEZONE WIB ===

    /**
     * Accessor untuk last login dengan timezone Indonesia
     */
    public function getLastLoginWibAttribute()
    {
        if (!$this->last_login_at) {
            return null;
        }
        
        // Convert ke timezone Indonesia (WIB = UTC+7)
        return $this->last_login_at->setTimezone('Asia/Jakarta');
    }

    /**
     * Accessor untuk format last login WIB
     */
    public function getLastLoginFormattedAttribute()
    {
        if (!$this->last_login_wib) {
            return 'Belum Login';
        }
        
        return $this->last_login_wib->format('d/m/Y H:i') . ' WIB';
    }

    /**
     * Accessor untuk relative time dengan WIB
     */
    public function getLastLoginRelativeAttribute()
    {
        if (!$this->last_login_wib) {
            return 'Belum pernah login';
        }
        
        return $this->last_login_wib->diffForHumans();
    }

    /**
     * Check if user has ever logged in
     */
    public function hasLoggedIn()
    {
        return !is_null($this->last_login_at) && $this->last_login_at->year > 1970;
    }

    /**
     * Update last login dengan timezone Jakarta
     */
    public function updateLastLoginWib()
    {
        $this->update([
            'last_login_at' => now('Asia/Jakarta')
        ]);
    }
}