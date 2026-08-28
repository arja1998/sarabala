<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;

class ContactEnquiryController extends Controller
{
    public function index()
    {
        $enquiries = ContactEnquiry::latest()->paginate(20);

        return view(
            'admin.contact-enquiries.index',
            compact('enquiries')
        );
    }

    public function show(ContactEnquiry $contactEnquiry)
    {
        if (!$contactEnquiry->status) {
            $contactEnquiry->update([
                'status' => 1
            ]);
        }

        return view(
            'admin.contact-enquiries.show',
            compact('contactEnquiry')
        );
    }

    public function destroy(ContactEnquiry $contactEnquiry)
    {
        $contactEnquiry->delete();

        return redirect()
            ->route('admin.contact-enquiries.index')
            ->with('success', 'Enquiry deleted successfully.');
    }
}