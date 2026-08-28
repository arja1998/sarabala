<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestimonialSection;
use Illuminate\Http\Request;

class TestimonialSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonialSections = TestimonialSection::latest()->get();

        return view('admin.testimonial-section.index', compact('testimonialSections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.testimonial-section.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'badge' => 'required|max:255',
            'title' => 'required|max:255',
            'description' => 'required',
            'review_text' => 'required|max:255',
        ]);

        TestimonialSection::create([
            'badge' => $request->badge,
            'title' => $request->title,
            'description' => $request->description,
            'review_text' => $request->review_text,
        ]);

        return redirect()
            ->route('admin.testimonial-sections.index')
            ->with('success', 'Testimonial Section added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TestimonialSection $testimonialSection)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TestimonialSection $testimonialSection)
    {
        return view('admin.testimonial-section.edit', compact('testimonialSection'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TestimonialSection $testimonialSection)
    {
        $request->validate([
            'badge' => 'required|max:255',
            'title' => 'required|max:255',
            'description' => 'required',
            'review_text' => 'required|max:255',
        ]);

        $testimonialSection->update([
            'badge' => $request->badge,
            'title' => $request->title,
            'description' => $request->description,
            'review_text' => $request->review_text,
        ]);

        return redirect()
            ->route('admin.testimonial-sections.index')
            ->with('success', 'Testimonial Section updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TestimonialSection $testimonialSection)
    {
        $testimonialSection->delete();

        return redirect()
            ->route('admin.testimonial-sections.index')
            ->with('success', 'Testimonial Section deleted successfully.');
    }
}