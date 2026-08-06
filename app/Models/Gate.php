<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gate extends Model
{
    protected $fillable = ['code', 'name', 'location', 'type', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }
}
