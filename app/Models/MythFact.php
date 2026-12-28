<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MythFact extends Model
{
    use HasFactory;

    protected $table = 'myths_facts';

    protected $fillable = [
        'statement',
        'is_fact',
        'explanation',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_fact' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
