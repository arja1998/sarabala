<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CateringPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'catering_category_id',
        'package_name',
        'sort_order',
        'status',
    ];

    /**
     * Package belongs to a category.
     */
    public function category()
    {
        return $this->belongsTo(CateringCategory::class);
    }

    /**
     * Package has many menu items.
     */
    public function items()
    {
        return $this->hasMany(CateringPackageItem::class)
            ->orderBy('sort_order');
    }

    /**
     * Package has many price slabs.
     */
    public function prices()
    {
        return $this->hasMany(CateringPackagePrice::class)
            ->orderBy('sort_order');
    }
}