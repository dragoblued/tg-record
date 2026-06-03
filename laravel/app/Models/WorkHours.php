<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkHours extends Model
{
    protected $fillable = [
        'staff_id',
        'start_time',
        'end_time',
        'weekday',
        'slot_interval',
    ];
}
