<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\ApplicantBooking;
use App\Models\Batch;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    public function loginForm()
    {
        return view('applicant.login');
    }

    public function verifyApplicant(Request $request)
    {
        $request->validate([
            'login_id' => 'required'
        ]);

        $loginId = $request->login_id;

        /*
        Dummy Data
        Later fetch from DL API
        */

        $applicant = [

            'name' => 'Prasant Kumar',

            'mobile' => '8637235805',

            'dl_number' => 'OD0520220001234',

            'dl_expiry_date' => '2026-06-20'

        ];

        /*
        Reserve Quota Logic
        */

        $days = Carbon::today()
            ->diffInDays(
                Carbon::parse($applicant['dl_expiry_date']),
                false
            );

        $quotaType = ($days <= 30)
            ? 'reserve'
            : 'normal';

        $batches = Batch::where('status', 'open')
            ->where('batch_start_date', '>', now())
            ->get();

        return view(
            'applicant.batch-list',
            compact(
                'applicant',
                'quotaType',
                'batches'
            )
        );
    }


    public function bookForm($id)
    {
        $batch = Batch::findOrFail($id);

        $applicant = [

            'name' => 'Ramesh Kumar',

            'mobile' => '8637235805',

            'dl_number' => 'OD0520220001234',

            'dl_expiry_date' => '2026-06-20'

        ];

        $days = Carbon::today()
                ->diffInDays(
                    Carbon::parse($applicant['dl_expiry_date']),
                    false
                );

        $quotaType = ($days <= 30)
            ? 'reserve'
            : 'normal';

        return view(
            'applicant.confirm-booking',
            compact(
                'batch',
                'applicant',
                'quotaType'
            )
        );
    }

    // public function saveBooking(Request $request)
    // {
    //     $batch = Batch::findOrFail($request->batch_id);

    //     $bookingNumber =
    //         'BK' . str_pad(
    //             ApplicantBooking::count() + 1,
    //             6,
    //             '0',
    //             STR_PAD_LEFT
    //         );

    //     $booking = ApplicantBooking::create([

    //         'booking_number' => $bookingNumber,

    //         'batch_id' => $batch->id,

    //         'institute_id' => $batch->institute_id,

    //         'training_program_id' =>
    //             $batch->training_program_id,

    //         'applicant_name' =>
    //             $request->applicant_name,

    //         'mobile' =>
    //             $request->mobile,

    //         'dl_number' =>
    //             $request->dl_number,

    //         'dl_expiry_date' =>
    //             $request->dl_expiry_date,

    //         'quota_type' =>
    //             $request->quota_type,

    //         'booking_status' =>
    //             'booked',

    //         'booked_at' =>
    //             now()

    //     ]);

    //     return redirect()
    //         ->route(
    //             'applicant.booking.success',
    //             $booking->id
    //         );
    // }

    public function saveBooking(Request $request)
{
    $batch = Batch::findOrFail($request->batch_id);

    /*
    |--------------------------------------------------------------------------
    | Check Capacity Before Booking
    |--------------------------------------------------------------------------
    */

    if ($request->quota_type == 'reserve')
    {
        if ($batch->booked_reserve_slots >= $batch->reserve_slots)
        {
            return back()->with(
                'error',
                'Reserve quota is full.'
            );
        }
    }
    else
    {
        if ($batch->booked_normal_slots >= $batch->normal_slots)
        {
            return back()->with(
                'error',
                'Normal quota is full.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Booking Number
    |--------------------------------------------------------------------------
    */

    $bookingNumber =
        'BK' . str_pad(
            ApplicantBooking::count() + 1,
            6,
            '0',
            STR_PAD_LEFT
        );

    /*
    |--------------------------------------------------------------------------
    | Save Booking
    |--------------------------------------------------------------------------
    */

    $booking = ApplicantBooking::create([

        'booking_number' => $bookingNumber,

        'batch_id' => $batch->id,

        'institute_id' => $batch->institute_id,

        'training_program_id' => $batch->training_program_id,

        'applicant_name' => $request->applicant_name,

        'mobile' => $request->mobile,

        'dl_number' => $request->dl_number,

        'dl_expiry_date' => $request->dl_expiry_date,

        'quota_type' => $request->quota_type,

        'booking_status' => 'booked',

        'booked_at' => now()

    ]);

    /*
    |--------------------------------------------------------------------------
    | Update Batch Slot Count
    |--------------------------------------------------------------------------
    */

    if ($request->quota_type == 'reserve')
    {
        $batch->increment('booked_reserve_slots');
    }
    else
    {
        $batch->increment('booked_normal_slots');
    }

    /*
    |--------------------------------------------------------------------------
    | Success Page
    |--------------------------------------------------------------------------
    */

    return redirect()->route(
        'applicant.booking.success',
        $booking->id
    );
}

    public function bookingSuccess($id)
{
    $booking = ApplicantBooking::findOrFail($id);

    return view(
        'applicant.success',
        compact('booking')
    );
}

public function voucher($id)
{
    $booking = ApplicantBooking::findOrFail($id);

    return view(
        'applicant.voucher',
        compact('booking')
    );
}


public function downloadVoucher($id)
{
    $booking =
        ApplicantBooking::findOrFail($id);

    $pdf = Pdf::loadView(
        'applicant.voucher-pdf',
        compact('booking')
    );

    return $pdf->download(
        'voucher-'.$booking->booking_number.'.pdf'
    );
}

}