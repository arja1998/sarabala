<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [

        'title',

        'slug',

        'image',

        'short_description',

        'description',

        'author',

        'publish_date',

        'meta_title',

        'meta_keywords',

        'meta_description',

        'schema_data',

        'serial',

        'status'

    ];
}