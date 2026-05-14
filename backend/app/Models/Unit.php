<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'symbol',
        'dimension',
        'is_base',
    ];

    protected $casts = [
        'is_base' => 'boolean',
    ];
}
