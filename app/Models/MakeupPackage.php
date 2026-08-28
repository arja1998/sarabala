<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MakeupPackage extends Model
{
    protected $fillable = [

        'makeup_service_id',

        'package_name',

        'sort_order',

        'status',

    ];

    public function service()
    {
        return $this->belongsTo(MakeupService::class, 'makeup_service_id');
    }

    public function items()
    {
        return $this->hasMany(MakeupPackageItem::class, 'package_id');
    }
}