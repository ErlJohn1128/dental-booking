<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Date extends Model
{
    protected $fiilable = [
        'date',
        'open_morning',
        'open_afternoon'
    ];

    public function casts(): array
    {
        return [
            'date' => 'datetime',
            'open_morning' => 'boolean',
            'opem_afternoon' => 'boolean'
        ];
    }
}
