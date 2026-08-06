<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealSchedule extends Model
{
    protected $fillable = ['foodcourt_id', 'meal_type', 'start_time', 'end_time', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function foodcourt(): BelongsTo
    {
        return $this->belongsTo(Foodcourt::class);
    }
}
