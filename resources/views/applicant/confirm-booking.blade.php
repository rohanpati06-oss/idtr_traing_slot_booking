@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        Confirm Booking
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('applicant.save.booking') }}">

            @csrf

            <input type="hidden"
                   name="batch_id"
                   value="{{ $batch->id }}">

            <input type="hidden"
                   name="applicant_name"
                   value="{{ $applicant['name'] }}">

            <input type="hidden"
                   name="mobile"
                   value="{{ $applicant['mobile'] }}">

            <input type="hidden"
                   name="dl_number"
                   value="{{ $applicant['dl_number'] }}">

            <input type="hidden"
                   name="dl_expiry_date"
                   value="{{ $applicant['dl_expiry_date'] }}">

            <input type="hidden"
                   name="quota_type"
                   value="{{ $quotaType }}">

            <h5>{{ $applicant['name'] }}</h5>

            <p>
                DL :
                {{ $applicant['dl_number'] }}
            </p>

            <p>
                Batch :
                {{ $batch->batch_name }}
            </p>

            <p>
                Start Date :
                {{ $batch->batch_start_date }}
            </p>

            <p>
                Quota :
                {{ strtoupper($quotaType) }}
            </p>

            <button class="btn btn-primary">

                Confirm Booking

            </button>

        </form>

    </div>

</div>

@endsection