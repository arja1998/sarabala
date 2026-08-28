<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [

        'name',

        'email',

        'phone',

        'event_type',

        'event_date',

        'headcount',

        'package',

        'location',

        'is_read'

    ];
}