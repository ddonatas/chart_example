<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chart extends Model
{
    protected $fillable = [
        'name',
        'x',
        'y',
        'category',
    ];

    protected $casts = [
        'x' => 'float',
        'y' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
