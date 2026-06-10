@extends('layouts.app')

@section('title','Edit User')

@section('content')

<div class="card">

    <div class="card-header">

        <h4>Edit Institute User</h4>

    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('users.update',$user->id) }}">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Institute</label>

                    <select name="institute_id"
                            class="form-control"
                            required>

                        <option value="">
                            Select Institute
                        </option>

                        @foreach($institutes as $institute)

                            <option value="{{ $institute->id }}"
                                {{ $user->institute_id == $institute->id ? 'selected' : '' }}>

                                {{ $institute->institute_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $user->name }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ $user->email }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Mobile</label>

                    <input type="text"
                           name="mobile"
                           class="form-control"
                           value="{{ $user->mobile }}"
                           required>

                </div>

                <!-- <div class="col-md-6 mb-3">

                    <label>Password</label>

                    <input type="password"
                        name="password"
                        class="form-control">

                    <small class="text-muted">
                        Leave blank to keep existing password
                    </small>

                </div> -->

                <div class="col-md-6 mb-3">

                    <label>Status</label>

                    <select name="status"
                            class="form-control">

                        <option value="1"
                            {{ $user->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                            {{ $user->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>

            </div>

            <div class="d-flex gap-2">

                <button type="submit"
                        class="btn btn-success">
                    Update
                </button>

                <a href="{{ route('users.index') }}"
                   class="btn btn-danger">
                    Back
                </a>

            </div>

        </form>

    </div>

</div>

@endsection