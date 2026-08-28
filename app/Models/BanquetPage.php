<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanquetPage extends Model
{
    protected $fillable = [

        'title',

        'slug',

        'featured_image',

        'short_description',

        'description',

        'terms_conditions',

        'status',

        'serial',

        'meta_title',

        'meta_keywords',

        'meta_description',

        'schema_data'

    ];
    public function packages()
{
    return $this->hasMany(BanquetPackage::class)
                ->orderBy('serial');
}
public function detailSections()
{
    return $this->hasMany(BanquetDetailSection::class)
                ->orderBy('serial');
}
    public function images()
    {
        return $this->hasMany(BanquetPageImage::class)
                    ->orderBy('serial');
    }
}