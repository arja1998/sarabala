<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('serial')->get();

        return view('admin.testimonial.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonial.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required|max:255',
            'designation' => 'nullable|max:255',
            'description' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'serial' => 'required|integer',
        ]);

        Testimonial::create([
            'client_name' => $request->client_name,
            'designation' => $request->designation,
            'description' => $request->description,
            'rating' => $request->rating,
            'serial' => $request->serial,
            'status' => 1,
        ]);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success','Testimonial added successfully.');
    }

    public function show(Testimonial $testimonial)
    {
        //
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonial.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'client_name' => 'required|max:255',
            'designation' => 'nullable|max:255',
            'description' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'serial' => 'required|integer',
        ]);

        $testimonial->update([
            'client_name' => $request->client_name,
            'designation' => $request->designation,
            'description' => $request->description,
            'rating' => $request->rating,
            'serial' => $request->serial,
        ]);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success','Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success','Testimonial deleted successfully.');
    }
}