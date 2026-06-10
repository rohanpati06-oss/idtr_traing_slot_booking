@extends('layouts.app')

@section('title','Institute Dashboard')

@section('content')

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-body">

                <h3>
                    Welcome,
                    {{ auth()->user()->name }}
                </h3>

                <p>
                    Institute Dashboard
                </p>

            </div>

        </div>

    </div>

</div>

@endsection