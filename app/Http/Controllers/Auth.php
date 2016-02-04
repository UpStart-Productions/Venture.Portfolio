<?php

namespace App\Http\Controllers;

use DB;
use Auth as AuthClass;
use Input;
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
    // Already logged in?
    if(AuthClass::check())
    {
      return redirect('dashboard');
    }  
    
    return view('layouts.auth', [])->nest('body', 'auth.login', []);
  }
  
  //
  // Logout
  //
  public function logout()
  {
    AuthClass::logout();
    return redirect('login');
  }
  
  //
  // Login Post.
  //
  public function login_post(Request $request)
  {    
    // Try to login.
    if(AuthClass::attempt([ 'email' => $request->input('UsersEmail'), 'password' => $request->input('UsersPassword') ]))
    {
      return [ 'status' => 1 ];
    } else
    {
      return [ 'status' => 0 ];
    }  
  }
}

/* End File */