<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abouts = About::latest()->get();

        return view('admin.about.index', compact('abouts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.about.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'badge'        => 'required|string|max:255',
            'title'        => 'required|string|max:255',
            'description'  => 'required',
            'button_text'  => 'required|string|max:255',
            'button_link'  => 'required|string|max:255',
        ]);

        About::create([
            'badge'        => $request->badge,
            'title'        => $request->title,
            'description'  => $request->description,
            'button_text'  => $request->button_text,
            'button_link'  => $request->button_link,
        ]);

        dd('store finished');

        return redirect()
            ->route('admin.abouts.index')
            ->with('success', 'About section created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(About $about)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(About $about)
    {
        return view('admin.about.edit', compact('about'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, About $about)
    {
        $request->validate([
            'badge'        => 'required|string|max:255',
            'title'        => 'required|string|max:255',
            'description'  => 'required',
            'button_text'  => 'required|string|max:255',
            'button_link'  => 'required|string|max:255',
        ]);

        $about->update([
            'badge'        => $request->badge,
            'title'        => $request->title,
            'description'  => $request->description,
            'button_text'  => $request->button_text,
            'button_link'  => $request->button_link,
        ]);

        return redirect()
            ->route('admin.abouts.index')
            ->with('success', 'About section updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $about)
    {
        $about->delete();

        return redirect()
            ->route('admin.abouts.index')
            ->with('success', 'About section deleted successfully.');
    }
}