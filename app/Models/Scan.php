<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'get_date',
        'use_times',
    ];

    protected $dates = ['get_date'];
}
