<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CateringCategory;

class CateringController extends Controller
{
public function show($slug)
{
    $category = CateringCategory::where('slug', $slug)
        ->where('status', 1)
        ->with([
            'packages.items',
            'packages.prices',
        ])
        ->firstOrFail();

    return view('frontend.catering.show', compact('category'));
}

}