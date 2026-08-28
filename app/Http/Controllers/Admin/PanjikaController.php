<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Panjika;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PanjikaController extends Controller
{
    /**
     * Display a listing.
     */
    public function index()
    {
        $panjikas = Panjika::orderBy('serial')->latest()->get();

        return view(
            'admin.panjikas.index',
            compact('panjikas')
        );
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.panjikas.create');
    }

    /**
     * Store new Panjika.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'banner_title' => 'required|max:255',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'serial' => 'required|integer',
        ]);

        $imageName = null;

        if ($request->hasFile('featured_image')) {

            $imageName = time() . '.' . $request->featured_image->extension();

            $request->featured_image->move(
                public_path('uploads/panjika'),
                $imageName
            );
        }

        Panjika::create([

            'title' => $request->title,

            'slug' => Str::slug($request->title),

            'banner_title' => $request->banner_title,

            'banner_description' => $request->banner_description,

            'featured_image' => $imageName,

            'meta_title' => $request->meta_title,

            'meta_description' => $request->meta_description,

            'meta_keywords' => $request->meta_keywords,

            'schema_data' => $request->schema_data,

            'serial' => $request->serial,

            'status' => $request->status ?? 1,

        ]);

        return redirect()
            ->route('admin.panjikas.index')
            ->with('success', 'Panjika created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Panjika $panjika)
    {
        return view(
            'admin.panjikas.edit',
            compact('panjika')
        );
    }

    /**
     * Update Panjika.
     */
    public function update(Request $request, Panjika $panjika)
    {
        $request->validate([
            'title' => 'required|max:255',
            'banner_title' => 'required|max:255',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'serial' => 'required|integer',
        ]);

        $imageName = $panjika->featured_image;

        if ($request->hasFile('featured_image')) {

            if (
                $imageName &&
                File::exists(public_path('uploads/panjika/' . $imageName))
            ) {
                File::delete(public_path('uploads/panjika/' . $imageName));
            }

            $imageName = time() . '.' . $request->featured_image->extension();

            $request->featured_image->move(
                public_path('uploads/panjika'),
                $imageName
            );
        }

        $panjika->update([

            'title' => $request->title,

            'slug' => Str::slug($request->title),

            'banner_title' => $request->banner_title,

            'banner_description' => $request->banner_description,

            'featured_image' => $imageName,

            'meta_title' => $request->meta_title,

            'meta_description' => $request->meta_description,

            'meta_keywords' => $request->meta_keywords,

            'schema_data' => $request->schema_data,

            'serial' => $request->serial,

            'status' => $request->status ?? 1,

        ]);

        return redirect()
            ->route('admin.panjikas.index')
            ->with('success', 'Panjika updated successfully.');
    }

    /**
     * Delete Panjika.
     */
    public function destroy(Panjika $panjika)
    {
        if (
            $panjika->featured_image &&
            File::exists(
                public_path('uploads/panjika/' . $panjika->featured_image)
            )
        ) {
            File::delete(
                public_path('uploads/panjika/' . $panjika->featured_image)
            );
        }

        $panjika->delete();

        return redirect()
            ->route('admin.panjikas.index')
            ->with('success', 'Panjika deleted successfully.');
    }
}