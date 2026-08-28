<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Panjika;

class PanjikaController extends Controller
{
    public function show($slug)
    {
        $panjika = Panjika::where('slug', $slug)
            ->where('status', 1)
            ->with([
                'images',
                'months.items'
            ])
            ->firstOrFail();

        $panjikas = Panjika::where('status',1)
            ->orderBy('serial')
            ->get();

        return view(
            'frontend.panjika.show',
            compact(
                'panjika',
                'panjikas'
            )
        );
    }
}