<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f5f5;">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-body">

                    <div class="text-center mb-4">

                        <img src="{{ asset('public/theme/dist/img/idtr_Logo.png') }}"
                             width="100">

                        <h4 class="mt-3">
                            Applicant Login
                        </h4>

                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('applicant.verify') }}">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Driving License Number / Mobile Number
                            </label>

                            <input type="text"
                                   name="login_id"
                                   class="form-control"
                                   placeholder="Enter DL Number or Mobile Number"
                                   required>

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">

                            Continue

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>