@extends('layouts.app')

@section('title','Institute Users')

@section('content')

<div class="card">

     <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">Institute Users</h4>

        <a href="{{ route('users.create') }}"
           class="btn btn-success ms-auto">
            Add User
        </a>

    </div>

    <div class="card-body">

        <table id="userTable"
               class="table table-bordered table-striped">

            <thead>

                <tr>
                    <th width="60">Sl No</th>
                    <th>Institute</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th width="150">Action</th>
                </tr>

            </thead>

            <tbody>

                @foreach($users as $user)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $user->institute->institute_name ?? '-' }}
                    </td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->email }}</td>

                    <td>{{ $user->mobile }}</td>

                    <td>

                        <a href="{{ route('users.edit',$user->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('users.destroy',$user->id) }}"
                              method="POST"
                              class="delete-form d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="button"
                                    class="btn btn-danger btn-sm delete-btn">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection


@push('styles')

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

@endpush


@push('scripts')

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function () {

    var table = $('#userTable').DataTable({

        responsive: true,

        pageLength: 10,

        lengthMenu: [10, 25, 50, 100],

        columnDefs: [
            {
                targets: 0,
                searchable: false,
                orderable: false
            }
        ],


    });

    table.on('order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'})
             .nodes()
             .each(function (cell, i) {

                 cell.innerHTML = i + 1;

             });

    }).draw();

});


$(document).on('click', '.delete-btn', function () {

    let form = $(this).closest('form');

    Swal.fire({

        title: 'Are you sure?',

        text: "You won't be able to revert this!",

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',

        cancelButtonColor: '#3085d6',

        confirmButtonText: 'Yes, Delete It'

    }).then((result) => {

        if (result.isConfirmed) {

            form.submit();

        }

    });

});

</script>

@endpush