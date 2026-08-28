<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;

class ContactEnquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

ContactEnquiry::create([
    'name'    => $request->name,
    'phone'   => $request->phone,
    'email'   => $request->email,
    'subject' => $request->subject,
    'message' => $request->message,
]);

return redirect()
    ->route('contact')
    ->with([
        'success' => 'Your enquiry has been submitted successfully. We will contact you shortly.',
        'scrollTop' => true,
    ]);
}
}