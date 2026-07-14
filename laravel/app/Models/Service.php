<?php

namespace App\Models;

use App\Enums\ServiceLevel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'photo',
        'name',
        'description',
        'level',
    ];

    protected function levelLabel(): Attribute
    {
        return Attribute::make(
            get: fn() => ServiceLevel::tryFrom((string) $this->level)?->label() ?? '',
        );
    }

    protected function casts(): array
    {
        return [
            'level' => 'string',
        ];
    }
}
