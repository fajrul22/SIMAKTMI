<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Roster extends Model
{
    protected $fillable = ['employee_id', 'roster_date', 'status', 'note', 'upload_id'];

    protected $casts = ['roster_date' => 'date'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function upload(): BelongsTo
    {
        return $this->belongsTo(RosterUpload::class, 'upload_id');
    }
}
