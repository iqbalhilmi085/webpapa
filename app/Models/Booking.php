<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'event_date',
        'location',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];
}
