<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographyCategory;
use App\Models\PhotographySlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PhotographySliderController extends Controller
{
    public function index()
    {
        $sliders = PhotographySlider::with('category')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view(
            'admin.photography.sliders.index',
            compact('sliders')
        );
    }

    public function create()
    {
        $categories = PhotographyCategory::where('status',1)
            ->orderBy('sort_order')
            ->get();

        return view(
            'admin.photography.sliders.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'photography_category_id'=>'required|exists:photography_categories,id',

            'title'=>'required|max:255',

            'image'=>'required|image|mimes:jpg,jpeg,png,webp',

            'sort_order'=>'nullable|integer',

            'status'=>'required'

        ]);

        $slider = new PhotographySlider();

        $slider->photography_category_id = $request->photography_category_id;
        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->button_text = $request->button_text;
        $slider->button_url = $request->button_url;
        $slider->sort_order = $request->sort_order ?? 0;
        $slider->status = $request->status;

        if($request->hasFile('image')){

            $image = $request->file('image');

            $name = time().'_'.$image->getClientOriginalName();

            $image->move(public_path('uploads/photography/sliders'),$name);

            $slider->image = 'uploads/photography/sliders/'.$name;

        }

        $slider->save();

        return redirect()
            ->route('admin.photography.sliders.index')
            ->with('success','Slider added successfully.');
    }

    public function edit(PhotographySlider $slider)
    {
        $categories = PhotographyCategory::where('status',1)
            ->orderBy('sort_order')
            ->get();

        return view(
            'admin.photography.sliders.edit',
            compact('slider','categories')
        );
    }

    public function update(Request $request, PhotographySlider $slider)
    {
        $request->validate([

            'photography_category_id'=>'required|exists:photography_categories,id',

            'title'=>'required|max:255',

            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp',

            'sort_order'=>'nullable|integer',

            'status'=>'required'

        ]);

        $slider->photography_category_id = $request->photography_category_id;
        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->button_text = $request->button_text;
        $slider->button_url = $request->button_url;
        $slider->sort_order = $request->sort_order ?? 0;
        $slider->status = $request->status;

        if($request->hasFile('image')){

            if($slider->image && File::exists(public_path($slider->image))){

                File::delete(public_path($slider->image));

            }

            $image = $request->file('image');

            $name = time().'_'.$image->getClientOriginalName();

            $image->move(public_path('uploads/photography/sliders'),$name);

            $slider->image = 'uploads/photography/sliders/'.$name;

        }

        $slider->save();

        return redirect()
            ->route('admin.photography.sliders.index')
            ->with('success','Slider updated successfully.');
    }

    public function destroy(PhotographySlider $slider)
    {
        if($slider->image && File::exists(public_path($slider->image))){

            File::delete(public_path($slider->image));

        }

        $slider->delete();

        return back()->with('success','Slider deleted successfully.');
    }
}