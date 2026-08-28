<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloristPage extends Model
{
    protected $fillable = [

        'banner_title',

        'banner_description',

        'meta_title',

        'meta_description',

        'meta_keywords',

        'schema_data',

        'status'

    ];
    public function services()
{
    return $this->hasMany(FloristService::class)
                ->orderBy('serial');
}
}