<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BanquetPage;

class BanquetController extends Controller
{
    public function show($slug)
    {
        $banquet = BanquetPage::where('slug', $slug)

            ->where('status',1)

            ->with([

                'images',

                'packages.items',

                'detailSections.items'

            ])

            ->firstOrFail();

        return view(
            'frontend.banquet.show',
            compact('banquet')
        );
    }
}