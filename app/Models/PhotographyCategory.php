<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PhotographyCategory extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'hero_title',
        'hero_description',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'schema_data',
        'sort_order',
        'status',
    ];

    /**
     * Automatically generate slug if empty.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->title);
            }
        });

        static::updating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->title);
            }
        });
    }

    /**
     * A photography category has many slider images.
     */
    public function sliders()
    {
        return $this->hasMany(PhotographySlider::class);
    }

    /**
     * A photography category has many packages.
     */
public function packages()
{
    return $this->belongsToMany(
        PhotographyPackage::class,
        'photography_category_package',
        'photography_category_id',
        'photography_package_id'
    )
    ->where('status', 1)
    ->orderBy('sort_order');
}
}