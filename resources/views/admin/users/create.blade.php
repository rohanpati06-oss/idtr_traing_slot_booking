@extends('layouts.app')

@section('title','Create User')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Create Institute User</h4>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('users.store') }}">

            @csrf

            <div class="mb-3">

                <label>Institute</label>

                <select name="institute_id"
                        class="form-control">

                    <option value="">
                        Select Institute
                    </option>

                    @foreach($institutes as $institute)

                    <option value="{{ $institute->id }}">
                        {{ $institute->institute_name }}
                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Name</label>

                <input type="text"
                       name="name"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Mobile</label>

                <input type="text"
                       name="mobile"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control">

            </div>

            <button class="btn btn-success">
                Save
            </button>

            <a href="{{ route('users.index') }}"
               class="btn btn-danger">
                Back
            </a>

        </form>

    </div>

</div>

@endsection