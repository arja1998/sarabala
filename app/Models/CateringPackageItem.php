<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CateringPackageItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'catering_package_id',
        'item_name',
        'sort_order',
    ];

    /**
     * Menu Item belongs to a Package.
     */
    public function package()
    {
        return $this->belongsTo(CateringPackage::class);
    }
}