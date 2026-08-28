<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enquiries = Enquiry::latest()->get();

        return view('admin.enquiry.index', compact('enquiries'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Enquiry $enquiry)
    {
        $enquiry->update([
            'is_read' => true
        ]);

        return view('admin.enquiry.show', compact('enquiry'));
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('success','Enquiry deleted successfully.');
    }
}