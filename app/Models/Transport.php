<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transport extends Model
{
    protected $fillable = ['code', 'name', 'plate_number', 'type', 'capacity', 'route', 'driver_name', 'driver_phone', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }
}
