<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ApplicantBooking;

class ApplicantController extends Controller
{
    public function index()
    {
        $bookings = ApplicantBooking::orderBy('id','desc')
                    ->get();

        return view(
            'institute.applicants.index',
            compact('bookings')
        );
    }

    public function verify($id)
    {
        $booking = ApplicantBooking::findOrFail($id);

        return view(
            'institute.applicants.verify',
            compact('booking')
        );
    }

    public function updateStatus(Request $request)
    {
        $request->validate([

            'booking_id' => 'required',

            'booking_status' => 'required'

        ]);

        $booking = ApplicantBooking::findOrFail(
            $request->booking_id
        );

        $booking->update([

            'booking_status' =>
                $request->booking_status,

            'rejection_reason' =>
                $request->rejection_reason,

            'verified_at' =>
                now(),

            'verified_by' =>
                auth()->id()

        ]);

        return redirect()
            ->route('institute.applicants')
            ->with(
                'success',
                'Applicant status updated successfully'
            );
    }

    
}