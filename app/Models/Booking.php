<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name', 'email', 'phone', 'booking_date', 'booking_time',
        'package', 'special_requests', 'status', 'photo_link', 'admin_notes'
    ];

    protected $casts = [
        'booking_date' => 'date'
    ];
}