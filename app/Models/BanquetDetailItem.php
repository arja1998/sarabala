<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanquetDetailItem extends Model
{
    protected $fillable=[

        'banquet_detail_section_id',

        'title',

        'value',

        'serial',

        'status'

    ];

    public function section()
    {
        return $this->belongsTo(BanquetDetailSection::class);
    }
}