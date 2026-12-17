<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'name',
        'reference_code',
        'phone_number',
        'email',
        'purpose',
        'concern',
        'start_time',
        'end_time',
        'status',
        'contact_consent'
    ];

    public function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'contact_consent' => 'boolean'
        ];
    }
}
