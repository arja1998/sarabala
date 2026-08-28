<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FloristPage;
use Illuminate\Http\Request;

class FloristPageController extends Controller
{
    public function edit()
    {
        $page = FloristPage::first();

        if (!$page) {

            $page = FloristPage::create([
                'banner_title' => 'Fresh Flowers for Every Celebration'
            ]);

        }

        return view(
            'admin.florist-page.edit',
            compact('page')
        );
    }

    public function update(Request $request)
    {
        $request->validate([

            'banner_title' => 'required|max:255',

            'banner_description' => 'nullable',

            'meta_title' => 'nullable|max:255',

            'meta_description' => 'nullable',

            'meta_keywords' => 'nullable',

            'schema_data' => 'nullable'

        ]);

        $page = FloristPage::first();

        $page->update([

            'banner_title' => $request->banner_title,

            'banner_description' => $request->banner_description,

            'meta_title' => $request->meta_title,

            'meta_description' => $request->meta_description,

            'meta_keywords' => $request->meta_keywords,

            'schema_data' => $request->schema_data,

            'status' => $request->has('status')

        ]);

        return back()->with(
            'success',
            'Florist page updated successfully.'
        );
    }
}