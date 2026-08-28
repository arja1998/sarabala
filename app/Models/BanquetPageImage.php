<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanquetPageImage extends Model
{
    protected $fillable = [

        'banquet_page_id',

        'image',

        'serial'

    ];

    public function banquet()
    {
        return $this->belongsTo(BanquetPage::class,'banquet_page_id');
    }

    public function images()
    {
    return $this->hasMany(BanquetPageImage::class)
                ->orderBy('serial');
    }
}