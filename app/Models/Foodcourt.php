<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Foodcourt extends Model
{
    protected $fillable = ['code', 'name', 'location', 'pic_name', 'capacity', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function mealSchedules(): HasMany
    {
        return $this->hasMany(MealSchedule::class);
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }
}
