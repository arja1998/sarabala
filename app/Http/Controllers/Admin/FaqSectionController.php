<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqSection;
use Illuminate\Http\Request;

class FaqSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqSections = FaqSection::latest()->get();

        return view('admin.faq-section.index', compact('faqSections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.faq-section.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'badge'  => 'required|max:255',
            'title'  => 'required|max:255',
            'phone'  => 'required|max:255',
            'email'  => 'required|email|max:255',
        ]);

        FaqSection::create([

            'badge' => $request->badge,

            'title' => $request->title,

            'phone' => $request->phone,

            'email' => $request->email,

        ]);

        return redirect()
            ->route('admin.faq-sections.index')
            ->with('success', 'FAQ Section created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FaqSection $faqSection)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FaqSection $faqSection)
    {
        return view('admin.faq-section.edit', compact('faqSection'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FaqSection $faqSection)
    {
        $request->validate([
            'badge'  => 'required|max:255',
            'title'  => 'required|max:255',
            'phone'  => 'required|max:255',
            'email'  => 'required|email|max:255',
        ]);

        $faqSection->update([

            'badge' => $request->badge,

            'title' => $request->title,

            'phone' => $request->phone,

            'email' => $request->email,

        ]);

        return redirect()
            ->route('admin.faq-sections.index')
            ->with('success', 'FAQ Section updated successfully.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(FaqSection $faqSection)
    {
        $faqSection->delete();

        return redirect()
            ->route('admin.faq-sections.index')
            ->with('success', 'FAQ Section deleted successfully.');
    }
}