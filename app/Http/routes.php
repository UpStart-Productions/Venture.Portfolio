<?php

// Auth Requests
Route::get('login', 'Auth@login');

// Web app Requests. (Authed)
Route::group([ 'middleware' => [ 'web', 'auth' ] ], function () 
{
  
  Route::get('/dashboard', 'MainController@template');
  
});

// Api Requests. (Authed)
Route::group([ 'middleware' => [ 'web', 'auth' ] ], function () 
{
  
  Route::get('/api/v1/projects', 'Api\V1\Projects@get');
  
});

/* End File */