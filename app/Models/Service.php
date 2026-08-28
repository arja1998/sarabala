<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [

        'title',

        'description',

        'button_text',

        'button_link',

        'serial',

        'status'

    ];

    public function images()
    {
        return $this->hasMany(ServiceImage::class)
            ->orderBy('serial');
    }
}