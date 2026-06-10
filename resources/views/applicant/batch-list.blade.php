@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">

        Applicant Details

    </div>

    <div class="card-body">

        <h5>{{ $applicant['name'] }}</h5>

        <p>DL No : {{ $applicant['dl_number'] }}</p>

        <p>Quota : {{ strtoupper($quotaType) }}</p>

    </div>

</div>

<br>

<div class="card">

    <div class="card-header">

        Available Batches

    </div>

    <div class="card-body">

        <table class="table">

            <thead>

                <tr>

                    <th>Batch</th>

                    <th>Start Date</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @foreach($batches as $batch)

                <tr>

                    <td>{{ $batch->batch_name }}</td>

                    <td>{{ $batch->batch_start_date }}</td>

                    <td>
                        <a href="{{ route('applicant.book',$batch->id) }}"
                        class="btn btn-success">
                        Book Now
                        </a>
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection