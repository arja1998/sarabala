<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PanjikaMonth extends Model
{
    protected $fillable = [
        'panjika_id',
        'title',
        'serial',
        'status'
    ];

    public function panjika()
    {
        return $this->belongsTo(Panjika::class);
    }

    public function items()
    {
        return $this->hasMany(PanjikaMonthItem::class)
                    ->orderBy('serial');
    }
}