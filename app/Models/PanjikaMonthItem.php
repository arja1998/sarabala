<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PanjikaMonthItem extends Model
{
    protected $fillable = [

        'panjika_month_id',

        'date',

        'day',

        'time',

        'description',

        'serial',

        'status'

    ];

    public function month()
    {
        return $this->belongsTo(
            PanjikaMonth::class,
            'panjika_month_id'
        );
    }
}