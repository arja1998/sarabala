<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CateringPackagePrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'catering_package_id',
        'guest_range',
        'price',
        'sort_order',
    ];

    /**
     * Price belongs to a Package.
     */
    public function package()
    {
        return $this->belongsTo(CateringPackage::class);
    }
}