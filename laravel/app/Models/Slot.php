<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    protected $fillable = [
        'staff_id',
        'service_id',
        'start_time',
        'end_time',
        'status',
        'user_id',
    ];
}
