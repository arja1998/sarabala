<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MakeupPackageItem extends Model
{
    protected $fillable = [

        'package_id',

        'brand_name',

        'price',

        'sort_order',

        'status',

    ];

    public function package()
    {
        return $this->belongsTo(MakeupPackage::class,'package_id');
    }
}