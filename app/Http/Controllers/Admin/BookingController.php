<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Mail\BookingConfirmedMail;
use Illuminate\Support\Facades\Mail;



class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::latest()->get();

        return view(
            'admin.booking.index',
            compact('bookings')
        );
    }

    public function show(Booking $booking)
    {
        return view(
            'admin.booking.show',
            compact('booking')
        );
    }

public function updateStatus(Request $request, Booking $booking)
{
    $request->validate([

        'status' => 'required|in:Pending,Confirmed,Cancelled',

    ]);

    $booking->update([

        'status' => $request->status,

    ]);

    // Send confirmation email
    if ($booking->status === 'Confirmed' && !empty($booking->email)) {

        Mail::to($booking->email)
            ->send(new BookingConfirmedMail($booking));

    }

    return back()->with(
        'success',
        'Booking status updated successfully.'
    );
}

    public function destroy(Booking $booking)
    {
        if (
            $booking->identity_proof &&
            \Storage::disk('public')->exists($booking->identity_proof)
        ) {

            \Storage::disk('public')->delete(
                $booking->identity_proof
            );

        }

        $booking->delete();

        return redirect()
            ->route('admin.admin.bookings.index')
            ->with(
                'success',
                'Booking deleted successfully.'
            );
    }
}