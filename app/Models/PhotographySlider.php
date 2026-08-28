<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotographySlider extends Model
{
    protected $fillable = [

        'photography_category_id',

        'title',

        'subtitle',

        'button_text',

        'button_url',

        'image',

        'sort_order',

        'status'

    ];

    public function category()
    {
        return $this->belongsTo(PhotographyCategory::class,'photography_category_id');
    }
}