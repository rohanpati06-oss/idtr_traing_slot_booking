@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header bg-success text-white">

        Booking Successful

    </div>

    <div class="card-body">

        <h4>
            {{ $booking->booking_number }}
        </h4>

        <p>
            Applicant :
            {{ $booking->applicant_name }}
        </p>

        <p>
            DL :
            {{ $booking->dl_number }}
        </p>

        <p>
            Status :
            {{ strtoupper($booking->booking_status) }}
        </p>

    </div>

    <div class="card-footer">

        <a href="{{ route(
            'applicant.download.voucher',
            $booking->id
        ) }}"
        class="btn btn-primary">

        Download Voucher

        </a>

</div>

@endsection