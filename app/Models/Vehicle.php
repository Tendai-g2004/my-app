<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate_number',
        'owner_name',
        'vehicle_type',
        'status',
        'notes',
    ];

    /**
     * Normalize plate numbers to uppercase without extraneous spaces.
     */
    public function setPlateNumberAttribute($value)
    {
        $this->attributes['plate_number'] = strtoupper(trim(preg_replace('/\s+/', ' ', $value)));
    }

    /**
     * Clean representation of plate number (alphanumerics only for fuzzy matching).
     */
    public static function cleanPlate(string $plate): string
    {
        return strtoupper(preg_replace('/[^A-Z0-9]/i', '', $plate));
    }

    /**
     * Check if vehicle is active.
     */
    public function isActive(): bool
    {
        return strtolower($this->status) === 'active';
    }

    /**
     * Access logs for this vehicle.
     */
    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class);
    }

    /**
     * Scope to only active vehicles.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
