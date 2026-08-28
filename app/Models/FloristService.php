<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloristService extends Model
{
    protected $fillable = [

        'florist_page_id',

        'title',

        'description',

        'button_text',

        'button_link',

        'image',

        'serial',

        'status'

    ];

    public function page()
    {
        return $this->belongsTo(FloristPage::class);
    }

    public function images()
    {
        return $this->hasMany(FloristServiceImage::class)
                    ->orderBy('serial');
    }
}