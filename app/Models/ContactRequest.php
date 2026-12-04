<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_id',
        'student_id',
        'opportunity_title',
        'message',
        'status',
    ];

    public function entity()
    {
        return $this->belongsTo(User::class, 'entity_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}