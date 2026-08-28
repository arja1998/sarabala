<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banquet extends Model
{
    protected $fillable = [

        'title',

        'description',

        'image',

        'serial',

        'status'

    ];
}