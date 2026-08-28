<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([

            'name'        => 'required|max:255',

            'email'       => 'required|email|max:255',

            'phone'       => 'required|max:20',

            'event_type'  => 'required',

            'event_date'  => 'required|date',

            'headcount'   => 'required|integer',

            'package'     => 'required',

            'location'    => 'required',

        ]);

        Enquiry::create([

            'name'        => $request->name,

            'email'       => $request->email,

            'phone'       => $request->phone,

            'event_type'  => $request->event_type,

            'event_date'  => $request->event_date,

            'headcount'   => $request->headcount,

            'package'     => $request->package,

            'location'    => $request->location,

        ]);

        return redirect()
            ->back()
            ->with('success','Thank you! Your enquiry has been submitted successfully.');

    }
}