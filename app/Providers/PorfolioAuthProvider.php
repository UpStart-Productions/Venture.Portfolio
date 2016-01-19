<?php 
  
namespace App\Providers;

use Auth;
use App\Library\PorfolioAuth;
use Illuminate\Support\ServiceProvider;

class PorfolioAuthProvider extends ServiceProvider 
{
  //
  // Bootstrap the application services.
  //
  public function boot()
  {   
    Auth::provider('porfolioauth', function($app, array $config) {
      return new PorfolioAuth();
    });    
  }

  //
  // Register the application services.
  //
  public function register()
  {
    //
  }
}

/* End File */