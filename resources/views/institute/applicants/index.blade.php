@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">

        Applicant Bookings

    </div>

    <div class="card-body">

        @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

        @endif

        <table class="table table-bordered">

            <thead>

            <tr>

                <th>Booking No</th>

                <th>Name</th>

                <th>Mobile</th>

                <th>DL Number</th>

                <th>Status</th>

                <th>Action</th>

            </tr>

            </thead>

            <tbody>

            @foreach($bookings as $booking)

            <tr>

                <td>
                    {{ $booking->booking_number }}
                </td>

                <td>
                    {{ $booking->applicant_name }}
                </td>

                <td>
                    {{ $booking->mobile }}
                </td>

                <td>
                    {{ $booking->dl_number }}
                </td>

                <td>

                    <span class="badge bg-info">

                        {{ strtoupper($booking->booking_status) }}

                    </span>

                </td>

                <td>

                    <a href="{{ route(
                        'institute.verify',
                        $booking->id
                    ) }}"
                    class="btn btn-primary btn-sm">

                        Verify

                    </a>

                </td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection