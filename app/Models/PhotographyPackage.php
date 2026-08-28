<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotographyPackage extends Model
{
    protected $fillable = [
        'package_name',
        'price',
        'sort_order',
        'status',
    ];

    public function features()
    {
        return $this->hasMany(
            PhotographyPackageFeature::class
        )->orderBy('sort_order');
    }

    public function categories()
    {
        return $this->belongsToMany(
            PhotographyCategory::class,
            'photography_category_package',
            'photography_package_id',
            'photography_category_id'
        );
    }
}