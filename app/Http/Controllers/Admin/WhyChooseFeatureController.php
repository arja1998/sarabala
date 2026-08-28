<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyChooseFeature;
use Illuminate\Http\Request;

class WhyChooseFeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $features = WhyChooseFeature::orderBy('serial')->get();

        return view('admin.why-choose-feature.index', compact('features'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.why-choose-feature.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'serial' => 'required|integer',
        ]);

        WhyChooseFeature::create([
            'title' => $request->title,
            'description' => $request->description,
            'serial' => $request->serial,
            'status' => 1,
        ]);

        return redirect()
            ->route('admin.why-choose-features.index')
            ->with('success', 'Feature added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(WhyChooseFeature $whyChooseFeature)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WhyChooseFeature $whyChooseFeature)
    {
        return view('admin.why-choose-feature.edit', compact('whyChooseFeature'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WhyChooseFeature $whyChooseFeature)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'serial' => 'required|integer',
        ]);

        $whyChooseFeature->update([
            'title' => $request->title,
            'description' => $request->description,
            'serial' => $request->serial,
        ]);

        return redirect()
            ->route('admin.why-choose-features.index')
            ->with('success', 'Feature updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WhyChooseFeature $whyChooseFeature)
    {
        $whyChooseFeature->delete();

        return redirect()
            ->route('admin.why-choose-features.index')
            ->with('success', 'Feature deleted successfully.');
    }
}