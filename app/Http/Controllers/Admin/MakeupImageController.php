<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MakeupImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MakeupImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $images = MakeupImage::orderBy('sort_order')->latest()->get();

        return view('admin.makeup.images.index', compact('images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.makeup.images.create');
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

            $destination = public_path('uploads/makeup');

            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $image->move($destination, $imageName);
        }

        MakeupImage::create([
            'image' => $imageName,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()
            ->route('admin.makeup-images.index')
            ->with('success', 'Slider image added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.makeup-images.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $image = MakeupImage::findOrFail($id);

        return view('admin.makeup.images.edit', compact('image'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, string $id)
    {
        $image = MakeupImage::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {

            $oldImage = public_path('uploads/makeup/' . $image->image);

            if (File::exists($oldImage)) {
                File::delete($oldImage);
            }

            $file = $request->file('image');

            $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $destination = public_path('uploads/makeup');

            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file->move($destination, $imageName);

            $image->image = $imageName;
        }

        $image->sort_order = $request->sort_order ?? 0;

        $image->save();

        return redirect()
            ->route('admin.makeup-images.index')
            ->with('success', 'Slider image updated successfully.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        $image = MakeupImage::findOrFail($id);

        $file = public_path('uploads/makeup/' . $image->image);

        if (File::exists($file)) {
            File::delete($file);
        }

        $image->delete();

        return redirect()
            ->route('admin.makeup-images.index')
            ->with('success', 'Slider image deleted successfully.');
    }
}