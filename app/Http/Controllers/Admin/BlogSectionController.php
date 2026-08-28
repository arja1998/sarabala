<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogSection;
use Illuminate\Http\Request;

class BlogSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogSections = BlogSection::latest()->get();

        return view('admin.blog-section.index', compact('blogSections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blog-section.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'badge' => 'required|max:255',
            'title' => 'required|max:255',
        ]);

        BlogSection::create([
            'badge' => $request->badge,
            'title' => $request->title,
        ]);

        return redirect()
            ->route('admin.blog-sections.index')
            ->with('success', 'Blog Section created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BlogSection $blogSection)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogSection $blogSection)
    {
        return view('admin.blog-section.edit', compact('blogSection'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BlogSection $blogSection)
    {
        $request->validate([
            'badge' => 'required|max:255',
            'title' => 'required|max:255',
        ]);

        $blogSection->update([
            'badge' => $request->badge,
            'title' => $request->title,
        ]);

        return redirect()
            ->route('admin.blog-sections.index')
            ->with('success', 'Blog Section updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogSection $blogSection)
    {
        $blogSection->delete();

        return redirect()
            ->route('admin.blog-sections.index')
            ->with('success', 'Blog Section deleted successfully.');
    }
}