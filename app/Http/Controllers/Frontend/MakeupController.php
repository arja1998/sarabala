<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\MakeupContent;
use App\Models\MakeupImage;
use App\Models\MakeupPortfolio;
use App\Models\MakeupService;

class MakeupController extends Controller
{
    public function index()
    {
        $content = MakeupContent::first();

        $sliderImages = MakeupImage::orderBy('sort_order')->get();

        $portfolioImages = MakeupPortfolio::orderBy('sort_order')->get();

        $services = MakeupService::where('status',1)
            ->with([
                'packages' => function ($query) {
                    $query->where('status',1)
                          ->orderBy('sort_order');
                },
                'packages.items' => function ($query) {
                    $query->where('status',1)
                          ->orderBy('sort_order');
                }
            ])
            ->orderBy('sort_order')
            ->get();

        return view('frontend.makeup', compact(
            'content',
            'sliderImages',
            'portfolioImages',
            'services'
        ));
    }
}