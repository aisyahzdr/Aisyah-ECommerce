<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

// use App\Models\Category;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\File;
// use Illuminate\Support\Facades\Validator;


// use Illuminate\Support\Facades\File;
// use Illuminate\Support\Facades\Validator;
// use Illuminate\Validation\ValidationException;

class DashboardController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth'); // or JwtAuthenticate::class
    }
  





    public function index()
    {
        return view('layout.dashboard');
    }
}
