<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScanLog extends Model
{
    protected $fillable = [
        'employee_id', 'qr_token', 'scan_type', 'scan_location',
        'gate_id', 'foodcourt_id', 'transport_id',
        'status', 'reject_reason', 'scanned_by', 'scanned_at',
    ];

    protected $casts = ['scanned_at' => 'datetime'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function gate(): BelongsTo
    {
        return $this->belongsTo(Gate::class);
    }

    public function foodcourt(): BelongsTo
    {
        return $this->belongsTo(Foodcourt::class);
    }

    public function transport(): BelongsTo
    {
        return $this->belongsTo(Transport::class);
    }
}
