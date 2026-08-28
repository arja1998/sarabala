<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CateringCategory extends Model
{
    use HasFactory;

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
     * Category has many packages.
     */
    public function packages()
    {
        return $this->hasMany(CateringPackage::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }
}