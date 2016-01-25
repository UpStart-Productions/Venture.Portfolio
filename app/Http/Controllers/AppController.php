<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AppController extends Controller
{
  //
  // Return the basic layout for our app.
  //
  public function template()
  {
    return view('layouts.app');
  }
}

/* End File */