<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PhotographyCategory;

class PhotographyController extends Controller
{
    public function show($slug)
    {
        $category = PhotographyCategory::with([
            'sliders',
            'packages.features'
        ])
        ->where('slug', $slug)
        
        ->firstOrFail();

        return view(
            'frontend.photography.show',
            compact('category')
        );
    }
}