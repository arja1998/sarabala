<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panjika extends Model
{
    protected $fillable = [

        'title',

        'slug',

        'banner_title',

        'banner_description',

        'featured_image',

        'meta_title',

        'meta_description',

        'meta_keywords',

        'schema_data',

        'serial',

        'status',

    ];

    /**
     * Gallery Images
     */
    public function images()
    {
        return $this->hasMany(
            PanjikaImage::class,
            'panjika_id'
        )->orderBy('serial');
    }
    

    /**
     * Months
     */
    public function months()
    {
        return $this->hasMany(
            PanjikaMonth::class,
            'panjika_id'
        )->orderBy('serial');
    }
}