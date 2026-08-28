<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [

        'badge',

        'title',

        'description',

        'button_text',

        'button_link'

    ];
}