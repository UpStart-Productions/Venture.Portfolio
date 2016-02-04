<?php

// Auth Requests
Route::get('login', 'Auth@login');

// ------------ API V1 Requests. (Authed) -------------- //

// This api is for non-web use or 3rd party vendors.
Route::group([ 'prefix' => 'api/v1', 'namespace' => 'Api\V1', 'middleware' => [  ] ], function () 
{
  
  // api/v1/users
  Route::get('users', 'Users@get');
  Route::get('users/{id}', 'Users@id');
  
});

// ------- API App Requests. (Authed) -------------------- //

// These should be nearly the same as the "API V1 Requests." group).
// We mainly call these out to use a different authenication driver. 
Route::group([ 'prefix' => 'api', 'namespace' => 'Api\V1', 'middleware' => [ ] ], function () 
{
  
  // api/users
  Route::get('users', 'Users@get');
  Route::get('users/{id}', 'Users@id');  
  
});

// ------- App Routes -------------------- //

// Web app Requests. (Authed)
Route::group([ 'middleware' => [  ] ], function () 
{
  // Default
  Route::get('/', 'AppController@template');
  
  // dashboard
  Route::get('/dashboard', 'AppController@template');
  // dashboard/{role}
  Route::get('/dashboard/{role}', 'AppController@template');
  
  // portfolios
  Route::get('/portfolios', 'AppController@template');
  Route::get('/portfolios/overview/{id}', 'AppController@template');
  Route::get('/portfolios/artifact/{id}/{section}', 'AppController@template');
  Route::get('/portfolios/artifact/edit/{artifact_id}', 'AppController@template');
  Route::get('/portfolios/artifact/add', 'AppController@template');
  
  // portfolio-manger
  Route::get('/portfolio-manager', 'AppController@template');
  Route::get('/portfolio-add-edit', 'AppController@template');
  
  // admin
  Route::get('/admin/account-manager', 'AppController@template');
  Route::get('/admin/account-add-edit', 'AppController@template');
  
  // users
  Route::get('/users', 'AppController@template');
  Route::get('/users/view/{id}', 'AppController@template');
  
});


/* End File */
