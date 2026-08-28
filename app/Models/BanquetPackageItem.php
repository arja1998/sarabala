<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanquetPackageItem extends Model
{
    protected $fillable = [

        'banquet_package_id',

        'duration',

        'kitchen_entry',

        'price',

        'serial',

        'status'

    ];

    public function package()
    {
        return $this->belongsTo(BanquetPackage::class);
    }
}