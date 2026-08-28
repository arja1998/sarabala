<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\FloristPage;

class FloristController extends Controller
{
    public function index()
    {
        $page = FloristPage::with([
            'services.images'
        ])->first();

        return view(
            'frontend.florist.index',
            compact('page')
        );
    }
}