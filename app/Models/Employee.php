<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Employee extends Model
{
    protected $fillable = [
        'nrp', 'name', 'photo', 'email', 'phone', 'gender', 'birth_date', 'address',
        'department_id', 'position_id', 'site_id', 'vendor_id',
        'join_date', 'id_card_expiry', 'employment_type', 'status', 'qr_token',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'join_date' => 'date',
        'id_card_expiry' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($employee) {
            if (empty($employee->qr_token)) {
                $employee->qr_token = Str::random(32) . time();
            }
        });
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function rosters(): HasMany
    {
        return $this->hasMany(Roster::class);
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }

    public function todayRoster()
    {
        return $this->rosters()->where('roster_date', today())->first();
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        return asset('images/default-avatar.png');
    }
}
