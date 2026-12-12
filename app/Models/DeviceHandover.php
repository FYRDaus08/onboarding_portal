<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceHandover extends Model
{
    protected $fillable = ['employee_id', 'issued_by', 'device_id', 'handover_date', 'condition', 'notes', 'acknowledged_at', 'return_date'];
}
