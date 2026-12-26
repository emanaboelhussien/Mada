<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
   protected $fillable = [
    'type',
    'title',
    'organization_name',
    'field',
    'deadline',
    'last_verified_at',
    'status',
    'description',
    'requirements',
    'apply_url',
];

    protected $casts = [
        'deadline' => 'date',
        'last_verified_at' => 'datetime',
    ];
}