<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IssueReport extends Model
{
    	protected $fillable = ['user_id', 'device_id', 'category_id', 'title', 'description', 'priority', 'status', 'resolution'];
}
