<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\CateringCategory;
use App\Models\CateringPackage;
use App\Models\PhotographyCategory;
use App\Models\PhotographyPackage;
use App\Models\Service;
use App\Models\Floristservice;
use App\Models\MakeupService;
use App\Models\MakeupPackage;





class BookingController extends Controller
{
public function index()
{
    $categories = CateringCategory::orderBy('title')->get();

    return view(
        'frontend.booking.index',
        compact('categories')
    );
}

public function getSubCategories(Request $request)
{
    switch ($request->service) {

        case 'catering':
            return CateringCategory::select('id', 'title')
                ->orderBy('title')
                ->get();

        case 'photography':
            return PhotographyCategory::select('id', 'title')
                ->orderBy('title')
                ->get();

        case 'services':

            return Service::select('id', 'title')
                ->orderBy('title')
                ->get();
        
        case 'florist':

        return Floristservice::select('id', 'title')
        ->orderBy('id')
        ->get();

        case 'makeup':

        return MakeupService::select('id', 'title')
        ->orderBy('title')
        ->get();
            

        default:
            return response()->json([]);
    }
}

public function getPackages(Request $request)
{
    switch ($request->service) {

        case 'catering':

            return CateringPackage::where(
                    'catering_category_id',
                    $request->subcategory
                )
                ->select('id', 'package_name')
                ->orderBy('package_name')
                ->get();


        case 'photography':

            return PhotographyPackage::whereHas('categories', function ($query) use ($request) {

                    $query->where('photography_categories.id', $request->subcategory);

                })
                ->select('id', 'package_name')
                ->orderBy('package_name')
                ->get();

case 'makeup':

    return MakeupPackage::where(
            'makeup_service_id',
            $request->subcategory
        )
        ->select('id', 'package_name')
        ->orderBy('package_name')
        ->get();

        default:

            return response()->json([]);
    }
}

    public function store(Request $request)
    {
        $request->validate([

            'service_category' => 'required|string|max:255',
            'sub_category'     => 'nullable|string|max:255',
            'package_name'     => 'nullable|string|max:255',

            'event_date'       => 'required|date',
            'event_time'       => 'nullable',

            'full_name'        => 'required|string|max:255',
            'phone'            => 'required|string|max:20',
            'email'            => 'required|email|max:255',
            'address'          => 'required|string',

            'identity_proof'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',

            'gst_required'     => 'required|boolean',

        ]);

        $identityProof = null;

        if ($request->hasFile('identity_proof')) {

            $identityProof = $request->file('identity_proof')
                ->store('bookings', 'public');

        }

        Booking::create([

            'service_category' => $request->service_category,
            'sub_category'     => $request->sub_category,
            'package_name'     => $request->package_name,

            'event_date'       => $request->event_date,
            'event_time'       => $request->event_time,

            'full_name'        => $request->full_name,
            'phone'            => $request->phone,
            'email'            => $request->email,
            'address'          => $request->address,

            'identity_proof'   => $identityProof,

            'gst_required'     => $request->gst_required,

            'status'           => 'Pending',

        ]);

        return redirect()
            ->back()
            ->with('success', 'Your booking request has been submitted successfully.');

    }
}