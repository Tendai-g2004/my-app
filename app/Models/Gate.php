<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'status',
        'state',
        'hardware_ip',
        'hardware_port',
        'hardware_token',
        'is_hardware_connected',
        'last_action',
        'last_action_at',
    ];

    protected $casts = [
        'is_hardware_connected' => 'boolean',
        'last_action_at' => 'datetime',
    ];

    /**
     * Check if gate is currently online.
     */
    public function isOnline(): bool
    {
        return strtolower($this->status) === 'online';
    }

    /**
     * Check if gate barrier is open.
     */
    public function isOpen(): bool
    {
        return strtolower($this->state) === 'opened';
    }

    /**
     * Check if physical hardware connection details are configured.
     */
    public function hasHardwareConfigured(): bool
    {
        return !empty($this->hardware_ip);
    }

    /**
     * Access logs recorded at this gate.
     */
    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class);
    }

    /**
     * Scope for online gates.
     */
    public function scopeOnline($query)
    {
        return $query->where('status', 'online');
    }
}
