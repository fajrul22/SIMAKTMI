<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RosterUpload extends Model
{
    protected $fillable = [
        'filename', 'original_filename', 'period', 'total_rows', 'success_rows',
        'failed_rows', 'status', 'notes', 'uploaded_by', 'approved_by', 'approved_at',
    ];

    protected $casts = ['approved_at' => 'datetime'];

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rosters(): HasMany
    {
        return $this->hasMany(Roster::class, 'upload_id');
    }
}
