<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloristServiceImage extends Model
{
    protected $fillable = [
        'florist_service_id',
        'image',
        'serial',
        'status',
    ];

    public function service()
    {
        return $this->belongsTo(
            FloristService::class,
            'florist_service_id'
        );
    }
}