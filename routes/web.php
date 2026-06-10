<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InstituteController;
use App\Http\Controllers\Admin\TrainingProgramController;
use App\Http\Controllers\Admin\BatchController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Applicant\BookingController;

/*
|--------------------------------------------------------------------------
| Login Routes
|--------------------------------------------------------------------------
*/
 
Route::get('/', function () {
 
    return redirect()->route('login');
 
});
 
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');
 
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post');
 
Route::get('/captcha', [LoginController::class, 'generateCaptcha'])
    ->name('captcha');
 
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');
 
 
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
 
Route::middleware(['auth'])->prefix('admin') ->group(function () {
 
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');
 
            /*
    |--------------------------------------------------------------------------
    | Institute
    |--------------------------------------------------------------------------
    */
 
    Route::resource('institutes', InstituteController::class);
    Route::get('/get-batch-date/{institute_id}',[BatchController::class, 'getBatchDate'])->name('get.batch.date');
 
 
    /*
    |--------------------------------------------------------------------------
    | Training Program
    |--------------------------------------------------------------------------
    */
 
    Route::resource('training-programs', TrainingProgramController::class);
 
/*
    |--------------------------------------------------------------------------
    | Batches
    |--------------------------------------------------------------------------
    */
 
    Route::resource('batches', BatchController::class);

/*
    |--------------------------------------------------------------------------
    | Institute Users
    |--------------------------------------------------------------------------
    */

    Route::resource('users', UserController::class);
 
});


// Institute Routes

Route::middleware(['auth'])->prefix('institute')->group(function () {

    Route::get('/dashboard',
        [\App\Http\Controllers\Institute\DashboardController::class,'index'])
        ->name('institute.dashboard');

    Route::get('/applicants',
        [\App\Http\Controllers\Institute\ApplicantController::class,'index'])
        ->name('institute.applicants');

    Route::get('/applicants/{id}/verify',
        [\App\Http\Controllers\Institute\ApplicantController::class,'verify'])
        ->name('institute.verify');

    Route::post('/applicants/update-status',
        [\App\Http\Controllers\Institute\ApplicantController::class,'updateStatus'])
        ->name('institute.update.status');

});


// Applicant Routes

Route::get('/applicant/login',
    [BookingController::class,'loginForm'])
    ->name('applicant.login');

Route::post('/applicant/verify',
    [BookingController::class,'verifyApplicant'])
    ->name('applicant.verify');

Route::get('/applicant/book/{batch}',
    [BookingController::class,'bookForm'])
    ->name('applicant.book');

Route::post('/applicant/save-booking',
    [BookingController::class,'saveBooking'])
    ->name('applicant.save.booking');

Route::get('/applicant/success/{id}',
    [BookingController::class,'bookingSuccess'])
    ->name('applicant.booking.success');

Route::get(
    '/applicant/voucher/{id}',
    [BookingController::class,'voucher'])
    ->name('applicant.voucher');

Route::get(
    '/applicant/download-voucher/{id}',
    [BookingController::class,'downloadVoucher'])
    ->name('applicant.download.voucher');
 