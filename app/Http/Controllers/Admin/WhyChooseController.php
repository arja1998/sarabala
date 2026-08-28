<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyChoose;
use Illuminate\Http\Request;

class WhyChooseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $whyChooses = WhyChoose::latest()->get();

        return view('admin.why-choose.index', compact('whyChooses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.why-choose.create');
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
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image = $request->file('image');

        $imageName = time().'.'.$image->getClientOriginalExtension();

        $image->move(public_path('uploads/why-choose'), $imageName);

        WhyChoose::create([

            'badge' => $request->badge,

            'title' => $request->title,

            'description' => $request->description,

            'image' => 'uploads/why-choose/'.$imageName,

        ]);

        return redirect()
            ->route('admin.why-chooses.index')
            ->with('success', 'Why Choose section added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(WhyChoose $whyChoose)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WhyChoose $whyChoose)
    {
        return view('admin.why-choose.edit', compact('whyChoose'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WhyChoose $whyChoose)
    {
        $request->validate([
            'badge' => 'required|max:255',
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $whyChoose->image;

        if ($request->hasFile('image')) {

            if (file_exists(public_path($whyChoose->image))) {

                unlink(public_path($whyChoose->image));

            }

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/why-choose'), $imageName);

            $imagePath = 'uploads/why-choose/'.$imageName;
        }

        $whyChoose->update([

            'badge' => $request->badge,

            'title' => $request->title,

            'description' => $request->description,

            'image' => $imagePath,

        ]);

        return redirect()
            ->route('admin.why-chooses.index')
            ->with('success', 'Why Choose section updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WhyChoose $whyChoose)
    {
        if (file_exists(public_path($whyChoose->image))) {

            unlink(public_path($whyChoose->image));

        }

        $whyChoose->delete();

        return redirect()
            ->route('admin.why-chooses.index')
            ->with('success', 'Why Choose section deleted successfully.');
    }
}