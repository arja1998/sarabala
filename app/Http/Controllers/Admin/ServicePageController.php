<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePage;
use Illuminate\Http\Request;

class ServicePageController extends Controller
{
    public function edit()
    {
        $servicePage = ServicePage::first();

        if (!$servicePage) {

            $servicePage = ServicePage::create([

                'title' => '',

                'description' => ''

            ]);

        }

        return view('admin.service-page.edit', compact('servicePage'));
    }

    public function update(Request $request)
    {
        $request->validate([

            'title' => 'required|max:255',

            'description' => 'required'

        ]);

        $servicePage = ServicePage::first();

        $servicePage->update([

            'title' => $request->title,

            'description' => $request->description

        ]);

        return redirect()
            ->route('admin.service-page.edit')
            ->with('success', 'Service page updated successfully.');
    }
}