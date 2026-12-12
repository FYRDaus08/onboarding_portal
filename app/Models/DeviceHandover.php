<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DeviceHandover extends Model
{
    protected $fillable = [
        'employee_id', 'issued_by', 'device_id', 'handover_date',
        'condition', 'notes', 'acknowledged_at', 'return_date',
    ];

    protected function casts(): array
    {
        return [
            'handover_date' => 'date',
            'return_date' => 'date',
            'acknowledged_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function accessories(): BelongsToMany
    {
        return $this->belongsToMany(Accessory::class, 'handover_accessory', 'handover_id', 'accessory_id');
    }

    // Human-readable status used in lists and the PDF
    public function state(): string
    {
        if ($this->return_date) {
            return 'Returned';
        }

        return $this->acknowledged_at ? 'Acknowledged' : 'Pending';
    }
}