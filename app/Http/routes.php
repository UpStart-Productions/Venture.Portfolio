<?php

// Auth Requests
Route::group([ 'middleware' => [ 'web' ] ], function ()
{
  Route::get('login', 'Auth@login');
  Route::get('logout', 'Auth@logout');
  Route::get('set_password/{hash}', 'Auth@set_password');  
  Route::post('login_post', 'Auth@login_post');
  Route::post('set_password_post/{hash}', 'Auth@set_password_post');
});

// ------------ API V1 Requests. (Authed) -------------- //

// This api is for non-web use or 3rd party vendors.
Route::group([ 'prefix' => 'api/v1', 'namespace' => 'Api\V1', 'middleware' => [ 'api' ] ], function ()
{
  
  // api/v1/users
  Route::get('users', 'Users@get');
  Route::get('users/type/{user_type}', 'Users@get');
  Route::get('users/me', 'Users@me');
  Route::get('users/{id}', 'Users@id');
  Route::post('users/create', 'Users@create');
  Route::post('users/delete/{id}', 'Users@delete');
  Route::post('users/update/{id}', 'Users@update');
  
  // api/v1/ptypes
  Route::get('ptypes', 'PTypes@get');  
  Route::get('ptypes/{id}', 'PTypes@id');
  Route::post('ptypes/delete/{id}', 'PTypes@delete');        
  Route::post('ptypes/create', 'PTypes@create');
  Route::post('ptypes/update/{id}', 'PTypes@update');
  
  Route::get('ptypes/get_candidates_for_ptype/{ptypeid}', 'PTypes@get_candidates_for_ptype');
  Route::get('ptypes/get_mentors_for_ptype/{ptypeid}', 'PTypes@get_mentors_for_ptype');
  Route::get('ptypes/get_reviewers_for_ptype/{ptypeid}', 'PTypes@get_reviewers_for_ptype');
  Route::post('ptypes/attach_user_to_ptype', 'PTypes@attach_user_to_ptype');
  Route::post('ptypes/remove_user_from_ptype', 'PTypes@remove_user_from_ptype');

  // api/v1/portfolios
  Route::get('portfolios/get_portfolios_for_dashboard', 'Portfolios@get_portfolios_for_dashboard');
  Route::get('portfolios/get_portfolio_menu/{portfolio_id}', 'Portfolios@get_portfolio_menu');
  Route::get('portfolios/get_portfolio_progress/{portfolio_id}', 'Portfolios@get_portfolio_progress');
  Route::post('portfolios/create', 'Portfolios@create');
  Route::get('portfolios', 'Portfolios@get');
  Route::get('portfolios/{id}', 'Portfolios@id');
  Route::post('portfolios/assign_user_to_portfolio', 'Portfolios@assign_user_to_portfolio');
  Route::get('portfolios/remove_user_from_portfolio', 'Portfolios@remove_user_from_portfolio');

  // api/artifacts
  Route::get('artifacts', 'Artifacts@get');
  Route::get('artifacts/get_media/{id}', 'Artifacts@get_media');
  Route::get('artifacts/{id}', 'Artifacts@id');
  Route::get('artifacts/get_artifacts_for_standard/{portfolioid}/{standardid}', 'Artifacts@get_artifacts_for_standard');
  Route::post('artifacts/add_media', 'Artifacts@add_media');  
  Route::post('artifacts/create', 'Artifacts@create'); 
  Route::post('artifacts/update/{id}', 'Artifacts@update');  
  Route::post('artifacts/delete/{id}', 'Artifacts@delete');  

  // api/v1/artifactextraelements
  Route::get('artifactextraelements', 'ArtifactExtraElements@get');
  Route::post('artifactextraelements/update/{id}', 'ArtifactExtraElements@update');
  Route::post('artifactextraelements/create', 'ArtifactExtraElements@create');
  Route::post('artifactextraelements/delete/{id}', 'ArtifactExtraElements@delete');
  
  // api/v1/standards
  Route::get('standards', 'Standards@get');
  // Get standards for ptype
  Route::get('standards/get_standards/{ptypeid}', 'Standards@get_standards');
  Route::get('standards/{id}', 'Standards@id');
  Route::post('standards/update/{id}', 'Standards@update');  
  Route::post('standards/create', 'Standards@create'); 
  Route::post('standards/delete/{id}', 'Standards@delete');
  Route::get('standards/standards-with-competencies/{id}', 'Standards@get_standards_with_competencies');

  // api/v1/competencies
  Route::get('competencies', 'Competencies@get');
  Route::post('competencies/update/{id}', 'Competencies@update');   
  Route::post('competencies/delete/{id}', 'Competencies@delete'); 

  // api/v1/artifactscompetlu
  Route::get('artifactscompetlu', 'ArtifactsCompetLu@get');
  
  // api/v1/artifactmedialu
  Route::get('artifactmedialu', 'ArtifactMediaLu@get');    
  Route::post('artifactmedialu/delete/{id}', 'ArtifactMediaLu@delete');  
  
  // api/v1/media
  Route::get('media/file/{id}/{name}', 'Media@file');  
  Route::post('media/upload_file/{type}', 'Media@upload_file');
  
});

// ------- API App Requests. (Authed) -------------------- //

// These should be nearly the same as the "API V1 Requests." group).
// We mainly call these out to use a different authenication driver. 
Route::group([ 'prefix' => 'api', 'namespace' => 'Api\V1', 'middleware' => [ 'web', 'auth' ] ], function ()
{
  
  // api/users
  Route::get('users', 'Users@get');
  Route::get('users/me', 'Users@me');
  Route::get('users/type/{user_type}', 'Users@get');
  Route::get('users/{id}', 'Users@id');
  Route::post('users/create', 'Users@create'); 
  Route::post('users/delete/{id}', 'Users@delete'); 
  Route::post('users/update/{id}', 'Users@update');
  
  // api/ptypes
  Route::get('ptypes', 'PTypes@get');
  Route::get('ptypes/{id}', 'PTypes@id');  
  Route::post('ptypes/create', 'PTypes@create'); 
  Route::post('ptypes/update/{id}', 'PTypes@update');  
  Route::post('ptypes/delete/{id}', 'PTypes@delete');

  Route::get('ptypes/get_candidates_for_ptype/{ptypeid}', 'PTypes@get_candidates_for_ptype');
  Route::get('ptypes/get_mentors_for_ptype/{ptypeid}', 'PTypes@get_mentors_for_ptype');
  Route::get('ptypes/get_reviewers_for_ptype/{ptypeid}', 'PTypes@get_reviewers_for_ptype');
  Route::get('ptypes/get_ptype_stats/{ptypeid}', 'PTypes@get_ptype_stats');
  Route::post('ptypes/attach_user_to_ptype', 'PTypes@attach_user_to_ptype');
  Route::post('ptypes/remove_user_from_ptype', 'PTypes@remove_user_from_ptype');

  // api/portfolios
  Route::get('portfolios/get_portfolios_for_dashboard', 'Portfolios@get_portfolios_for_dashboard');
  Route::get('portfolios/{id}', 'Portfolios@id');
  Route::get('portfolios/get_portfolio_menu/{portfolio_id}', 'Portfolios@get_portfolio_menu');
  Route::get('portfolios/get_portfolio_progress/{portfolio_id}', 'Portfolios@get_portfolio_progress');
  Route::post('portfolios/create', 'Portfolios@create');
  Route::get('portfolios', 'Portfolios@get');

  Route::post('portfolios/assign_user_to_portfolio', 'Portfolios@assign_user_to_portfolio');
  Route::get('portfolios/remove_user_from_portfolio/{portfolio_user_lu_id}', 'Portfolios@remove_user_from_portfolio');
  
  // api/artifacts
  // Get all artifacts
  Route::get('artifacts', 'Artifacts@get');  
  // Get one artifact by id
  Route::get('artifacts/{id}', 'Artifacts@id');
  // Get all artifacts for a standard
  Route::get('artifacts/get_artifacts_for_standard/{portfolioid}/{standardid}', 'Artifacts@get_artifacts_for_standard');

  Route::get('artifacts/get_media/{id}', 'Artifacts@get_media');  
  Route::post('artifacts/add_media', 'Artifacts@add_media');       
  Route::post('artifacts/create', 'Artifacts@create'); 
  Route::post('artifacts/update/{id}', 'Artifacts@update');  
  Route::post('artifacts/delete/{id}', 'Artifacts@delete');     
  
  // api/artifactextraelements
  Route::get('artifactextraelements', 'ArtifactExtraElements@get');
  Route::post('artifactextraelements/update/{id}', 'ArtifactExtraElements@update');
  Route::post('artifactextraelements/create', 'ArtifactExtraElements@create');
  Route::post('artifactextraelements/delete/{id}', 'ArtifactExtraElements@delete');

  // api/v1/standards
  Route::get('standards', 'Standards@get');
  // Get standards for ptype
  Route::get('standards/get_standards/{ptype_id}', 'Standards@get_standards');
  Route::get('standards/{id}', 'Standards@id');
  Route::post('standards/update/{id}', 'Standards@update');
  Route::post('standards/create', 'Standards@create');
  Route::post('standards/delete/{id}', 'Standards@delete');  
  Route::get('standards/standards-with-competencies/{id}', 'Standards@get_standards_with_competencies');
  
  // api/competencies
  Route::get('competencies', 'Competencies@get');
  Route::post('competencies/update/{id}', 'Competencies@update'); 
  Route::post('competencies/create', 'Competencies@create');
  Route::post('competencies/delete/{id}', 'Competencies@delete'); 
  
  // api/artifactscompetlu
  Route::get('artifactscompetlu', 'ArtifactsCompetLu@get');  

  // api/artifactmedialu
  Route::get('artifactmedialu', 'ArtifactMediaLu@get');    
  Route::post('artifactmedialu/delete/{id}', 'ArtifactMediaLu@delete');
    
  // api/media
  Route::get('media/file/{id}/{name}', 'Media@file');
  Route::post('media/upload_file/{type}', 'Media@upload_file');         
  
});

// ------- App Routes -------------------- //

// Web app Requests. (Authed)
Route::group([ 'middleware' => [ 'web', 'auth' ] ], function ()
{
  // Default
  Route::get('/', 'AppController@template');
  
  // dashboard
  Route::get('/dashboard', 'AppController@template');
  
  // portfolios
  Route::get('/portfolios', 'AppController@template');
  Route::get('/portfolios/overview/{id}', 'AppController@template');

  // artifacts
  Route::get('/portfolios/artifact/{id}/{section}', 'AppController@template');
  Route::get('/portfolios/artifact/{id}/{section}/{artifactid}', 'AppController@template');
  Route::get('/portfolios/artifact-edit/{id}/{section}', 'AppController@template');
  Route::get('/portfolios/artifact/add', 'AppController@template');
  
  // portfolio-types
  Route::get('/portfolio-types/portfolio-manager', 'AppController@template');
  Route::get('/portfolio-types/portfolio-add-edit', 'AppController@template');
  Route::get('/portfolio-types/portfolio-add-edit/{id}', 'AppController@template');  
  Route::get('/portfolio-types/standards-competencies-add-edit/{id}', 'AppController@template');
  Route::get('/portfolio-types/artifact-elements-add-edit/{id}', 'AppController@template');
  Route::get('/portfolio-types/portfolio-view/{id}', 'AppController@template');
  
  // admin
  Route::get('/admin/account-manager', 'AppController@template');
  Route::get('/admin/account-add-edit', 'AppController@template');
  
  // users
  Route::get('/users', 'AppController@template');

  Route::get('/users/view/{id}', 'AppController@template');
  Route::get('/users/add', 'AppController@template');
  Route::get('/users/edit/{id}', 'AppController@template');
  Route::get('/users/profile/{id}', 'AppController@template');
  
  // file manager
  Route::get('/files', 'AppController@template');

  // help and tutorials
  Route::get('/help', 'AppController@template');

});

// ------------ Centcom Routes -------------- //
Route::group([ 'prefix' => 'centcom', 'namespace' => 'Centcom', 'middleware' => [  ] ], function ()
{
  // centcom/accounts
  Route::get('/accounts/register', 'Accounts@register');
  Route::post('/accounts/register_post', 'Accounts@register_post');

});

/* End File */
