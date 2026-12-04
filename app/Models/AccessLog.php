<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'gate_id',
        'vehicle_id',
        'plate_number',
        'confidence',
        'result',
        'decision_reason',
        'snapshot_path',
        'operator_notes',
    ];

    protected $casts = [
        'confidence' => 'float',
    ];

    /**
     * Relationship to Gate.
     */
    public function gate(): BelongsTo
    {
        return $this->belongsTo(Gate::class)->withDefault([
            'name' => 'Main Gate',
            'location' => 'Main Entrance',
        ]);
    }

    /**
     * Relationship to registered Vehicle (if matched).
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Helpers for checking result.
     */
    public function isGranted(): bool
    {
        return strtoupper($this->result) === 'GRANTED';
    }

    public function isDenied(): bool
    {
        return strtoupper($this->result) === 'DENIED';
    }

    public function isReview(): bool
    {
        return strtoupper($this->result) === 'REVIEW';
    }

    /**
     * CSS color badge class based on result.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match (strtoupper($this->result)) {
            'GRANTED' => [
                'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'color' => '#10b981',
                'icon' => 'fa-circle-check',
                'label' => 'GRANTED'
            ],
            'DENIED' => [
                'bg' => 'bg-rose-50 text-rose-700 border-rose-200',
                'color' => '#ef4444',
                'icon' => 'fa-circle-xmark',
                'label' => 'DENIED'
            ],
            default => [
                'bg' => 'bg-amber-50 text-amber-700 border-amber-200',
                'color' => '#f59e0b',
                'icon' => 'fa-triangle-exclamation',
                'label' => 'REVIEW'
            ],
        };
    }

    /**
     * Scopes.
     */
    public function scopeGranted($query)
    {
        return $query->where('result', 'GRANTED');
    }

    public function scopeDenied($query)
    {
        return $query->where('result', 'DENIED');
    }

    public function scopeReview($query)
    {
        return $query->where('result', 'REVIEW');
    }
}
