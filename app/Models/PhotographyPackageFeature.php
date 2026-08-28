<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotographyPackageFeature extends Model
{
    protected $fillable = [
        'photography_package_id',
        'feature',
        'sort_order',
    ];

    /**
     * Package Relationship
     */
    public function package()
    {
        return $this->belongsTo(
            PhotographyPackage::class,
            'photography_package_id'
        );
    }
}