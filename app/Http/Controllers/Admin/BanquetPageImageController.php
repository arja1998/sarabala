<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BanquetPage;
use App\Models\BanquetPageImage;
use Illuminate\Http\Request;

class BanquetPageImageController extends Controller
{
    public function index(BanquetPage $banquetPage)
    {
        $images = $banquetPage->images()
            ->orderBy('serial')
            ->get();

        return view(
            'admin.banquet-page-image.index',
            compact('banquetPage', 'images')
        );
    }

    public function create(BanquetPage $banquetPage)
    {
        return view(
            'admin.banquet-page-image.create',
            compact('banquetPage')
        );
    }

    public function store(Request $request, BanquetPage $banquetPage)
    {
        $request->validate([

            'images' => 'required',

            'images.*' => 'image|mimes:jpg,jpeg,png,webp',

            'serial' => 'required|integer'

        ]);

        $serial = $request->serial;

        foreach ($request->file('images') as $file) {

            $filename = time().'_'.uniqid().'.'.$file->extension();

            $file->move(
                public_path('uploads/banquet-pages'),
                $filename
            );

            BanquetPageImage::create([

                'banquet_page_id' => $banquetPage->id,

                'image' => $filename,

                'serial' => $serial++

            ]);
        }

        return redirect()
            ->route('admin.banquet-pages.images.index', $banquetPage->id)
            ->with('success', 'Images uploaded successfully.');
    }

    public function edit(BanquetPage $banquetPage, BanquetPageImage $image)
    {
        return view(
            'admin.banquet-page-image.edit',
            compact('banquetPage', 'image')
        );
    }

    public function update(Request $request, BanquetPage $banquetPage, BanquetPageImage $image)
    {
        $request->validate([

            'serial' => 'required|integer',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'

        ]);

        $filename = $image->image;

        if ($request->hasFile('image')) {

            if (file_exists(public_path('uploads/banquet-pages/'.$filename))) {

                unlink(public_path('uploads/banquet-pages/'.$filename));

            }

            $filename = time().'_'.uniqid().'.'.$request->image->extension();

            $request->image->move(
                public_path('uploads/banquet-pages'),
                $filename
            );
        }

        $image->update([

            'image' => $filename,

            'serial' => $request->serial

        ]);

        return redirect()
            ->route('admin.banquet-pages.images.index', $banquetPage->id)
            ->with('success', 'Image updated successfully.');
    }

    public function destroy(BanquetPage $banquetPage, BanquetPageImage $image)
    {
        if (file_exists(public_path('uploads/banquet-pages/'.$image->image))) {

            unlink(public_path('uploads/banquet-pages/'.$image->image));

        }

        $image->delete();

        return redirect()
            ->route('admin.banquet-pages.images.index', $banquetPage->id)
            ->with('success', 'Image deleted successfully.');
    }
}