<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [

        // Service Details
        'service_category',
        'sub_category',
        'package_name',

        // Event Details
        'event_date',
        'event_time',

        // Guest Information
        'full_name',
        'phone',
        'email',
        'address',

        // Verification
        'identity_proof',
        'gst_required',

        // Admin
        'status',
        'admin_note',

    ];
}