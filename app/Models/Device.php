<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = ['asset_tag', 'serial_no', 'brand', 'model', 'os', 'status', 'warranty_end'];
}
