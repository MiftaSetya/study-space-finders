<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudySpace extends Model
{
    protected $fillable = [
        'name',
        'type',
        'wifi',
        'power_outlet',
        'noise',
        'cost_idr',
        'group_friendly',
        'capacity',
    ];

    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'type' => 'string',
        'wifi' => 'boolean',
        'power_outlet' => 'boolean',
        'noise' => 'string',
        'cost_idr' => 'integer',
        'group_friendly' => 'boolean',
        'capacity' => 'integer',
    ];
}
