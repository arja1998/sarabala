<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MakeupService extends Model
{
    protected $fillable = [

        'title',

        'sort_order',

        'status',

    ];
    public function packages()
{
    return $this->hasMany(MakeupPackage::class);
}
}