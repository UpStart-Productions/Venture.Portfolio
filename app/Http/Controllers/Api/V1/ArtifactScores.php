<?php

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use App\Library\Me;
use App\Helpers\HelpersPortfolio;

class ArtifactScores extends \App\Library\ApiController
{
  //
  // Score artifact 
  //
  public function score($ArtifactsId)
  {
    $class = 'App\Library\Scoring\\' . Me::get_account('AccountsScoringPlugins');
    $scoring = App::make($class);
    
    // Score artifact
    if(! $score = $scoring->score_artifact($ArtifactsId, request()->all()))
    {
      return $this->api_response(null, 0);
    }
    
    return $this->api_response();
  }   
}

/* End File */