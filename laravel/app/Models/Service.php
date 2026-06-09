<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    const LEVEL_LOW = 1;
    const LEVEL_HIGH = 2;

    protected $fillable = [
        'photo',
        'name',
        'description',
        'level',
    ];
}
