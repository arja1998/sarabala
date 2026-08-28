<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PanjikaImage extends Model
{
    protected $fillable = [
        'panjika_id',
        'image',
        'serial',
        'status'
    ];

    public function panjika()
    {
        return $this->belongsTo(Panjika::class);
    }
}