<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MakeupContent extends Model
{
    protected $fillable = [

        'title',

        'description_1',

        'description_2',

        'description_3',

        'description_4',

        'book_button_text',

        'book_button_link',

        'call_button_text',

        'call_number',

    ];
}