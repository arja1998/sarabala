<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Panjika;
use App\Models\PanjikaImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PanjikaImageController extends Controller
{
    /**
     * Display all images of a Panjika.
     */
    public function index(Panjika $panjika)
    {
        $images = $panjika->images()->latest()->get();

        return view(
            'admin.panjikas.images.index',
            compact('panjika', 'images')
        );
    }

    /**
     * Store multiple images.
     */
    public function store(Request $request, Panjika $panjika)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                $image->move(
                    public_path('uploads/panjika'),
                    $imageName
                );

                PanjikaImage::create([
                    'panjika_id' => $panjika->id,
                    'image'       => $imageName,
                    'serial'      => 1,
                    'status'      => 1,
                ]);
            }
        }

        return redirect()
            ->route('admin.panjika.images.index', $panjika->id)
            ->with('success', 'Images uploaded successfully.');
    }

    /**
     * Delete image.
     */
    public function destroy(Panjika $panjika, PanjikaImage $image)
    {
        $path = public_path('uploads/panjika/' . $image->image);

        if (File::exists($path)) {
            File::delete($path);
        }

        $image->delete();

        return back()->with('success', 'Image deleted successfully.');
    }
}
