<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use Illuminate\Http\Request;

class HeroSliderController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::orderBy('serial')->get();

        return view('admin.hero-slider.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.hero-slider.create');
    }

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|max:255',
        'description' => 'nullable',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        'serial' => 'required|integer',
    ]);

    $image = $request->file('image');
    $imageName = time() . '.' . $image->getClientOriginalExtension();

    $image->move(public_path('uploads/hero-slider'), $imageName);

    HeroSlider::create([
        'title' => $request->title,
        'description' => $request->description,
        'image' => 'uploads/hero-slider/' . $imageName,
        'serial' => $request->serial,
        'status' => 1,
    ]);

    return redirect()
        ->route('admin.hero-sliders.index')
        ->with('success', 'Hero Slider Added Successfully.');
}

    public function edit(HeroSlider $heroSlider)
    {
        return view('admin.hero-slider.edit', compact('heroSlider'));
    }

public function update(Request $request, HeroSlider $heroSlider)
{
    $request->validate([
        'title' => 'required|max:255',
        'description' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'serial' => 'required|integer',
    ]);

    $imagePath = $heroSlider->image;

    if ($request->hasFile('image')) {

        if (file_exists(public_path($heroSlider->image))) {
            unlink(public_path($heroSlider->image));
        }

        $image = $request->file('image');

        $imageName = time() . '.' . $image->getClientOriginalExtension();

        $image->move(public_path('uploads/hero-slider'), $imageName);

        $imagePath = 'uploads/hero-slider/' . $imageName;
    }

    $heroSlider->update([
        'title' => $request->title,
        'description' => $request->description,
        'image' => $imagePath,
        'serial' => $request->serial,
    ]);

    return redirect()
        ->route('admin.hero-sliders.index')
        ->with('success', 'Hero Slider Updated Successfully.');
}

public function destroy(HeroSlider $heroSlider)
{
    if (file_exists(public_path($heroSlider->image))) {
        unlink(public_path($heroSlider->image));
    }

    $heroSlider->delete();

    return redirect()
        ->route('admin.hero-sliders.index')
        ->with('success', 'Hero Slider Deleted Successfully.');
}
}