<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MakeupContent;

class MakeupContentController extends Controller
{
    public function edit()
    {
        $content = MakeupContent::first();

        return view(
            'admin.makeup.content.edit',
            compact('content')
        );
    }

    public function update(Request $request)
    {
        $request->validate([

            'title' => 'required|string|max:255',

            'description_1' => 'nullable',

            'description_2' => 'nullable',

            'description_3' => 'nullable',

            'description_4' => 'nullable',

            'book_button_text' => 'required',

            'book_button_link' => 'nullable',

            'call_button_text' => 'required',

            'call_number' => 'nullable',

        ]);

        $content = MakeupContent::first();

        if (!$content) {

            $content = new MakeupContent();
        }

        $content->fill($request->all());

        $content->save();

        return back()->with('success', 'Makeup content updated successfully.');
    }
}