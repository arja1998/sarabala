<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanquetDetailSection extends Model
{
    protected $fillable=[

        'banquet_page_id',

        'title',

        'serial',

        'status'

    ];

    public function banquet()
    {
        return $this->belongsTo(BanquetPage::class);
    }

    public function items()
    {
        return $this->hasMany(BanquetDetailItem::class)
                    ->orderBy('serial');
    }
}