<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('institute.dashboard');
    }
}