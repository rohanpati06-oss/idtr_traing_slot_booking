@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">

        Verify Applicant

    </div>

    <div class="card-body">

        <table class="table">

            <tr>
                <th>Booking No</th>
                <td>{{ $booking->booking_number }}</td>
            </tr>

            <tr>
                <th>Name</th>
                <td>{{ $booking->applicant_name }}</td>
            </tr>

            <tr>
                <th>Mobile</th>
                <td>{{ $booking->mobile }}</td>
            </tr>

            <tr>
                <th>DL Number</th>
                <td>{{ $booking->dl_number }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>{{ strtoupper($booking->booking_status) }}</td>
            </tr>

        </table>

        <form method="POST"
              action="{{ route('institute.update.status') }}">

            @csrf

            <input
                type="hidden"
                name="booking_id"
                value="{{ $booking->id }}">

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="booking_status"
                    class="form-control">

                    <option value="verified">

                        Verified

                    </option>

                    <option value="rejected">

                        Rejected

                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label>
                    Rejection Reason
                </label>

                <textarea
                    name="rejection_reason"
                    class="form-control"></textarea>

            </div>

            <button
                class="btn btn-success">

                Save Verification

            </button>

        </form>

    </div>

</div>

@endsection