<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class Auth extends Controller
{
  //
  // Login.
  //
  public function login()
  {
    return view('layouts.auth', [])->nest('body', 'auth.login', []);
  }
}

/* End File */