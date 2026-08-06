<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role_id', 'employee_id', 'guard', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function hasRole(string $roleName): bool
    {
        return $this->role?->name === $roleName;
    }

    public function isAdmin(): bool
    {
        if (in_array($this->role?->name, ['admin', 'hr', 'security_supervisor', 'control_room', 'it_admin'])) {
            return true;
        }
        return (in_array($this->guard, ['admin', 'web']) || empty($this->guard)) && (empty($this->role_id) || $this->role?->name === 'admin');
    }

    public function isScanner(): bool
    {
        return $this->guard === 'scanner' || in_array($this->role?->name, ['scanner_gate', 'scanner_transport', 'scanner_visitor']);
    }

    public function isFoodcourt(): bool
    {
        return $this->guard === 'foodcourt' || $this->hasRole('scanner_foodcourt');
    }

    public function isEmployee(): bool
    {
        return $this->guard === 'employee' || $this->hasRole('employee') || !empty($this->employee_id);
    }
}
