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
  // Construct.
  //
  public function __construct()
  {
    parent::__construct();

    // Load shared modals
    $this->ArtifactScores_model = App::make('App\Models\ArtifactScores');
    $this->Portfolios_model = App::make('App\Models\Portfolios');
  }

  //
  // Score artifact
  //
  public function score($ArtifactsId)
  {
    $class = 'App\Library\Scoring\\' . $this->request->input('plugin_name');
    $scoring = App::make($class);

    // Score artifact
    if(! $score = $scoring->score_artifact($ArtifactsId, request()->all()))
    {
      return $this->api_response(null, 0);
    }
    $result = $score;
    return $this->api_response( $result );
  }

  //
  // Get scoring data for Artifact, for me the reviewer.
  //
  public function get_score_for_artifact($ArtifactsId, $plugin_name)
  {
    $class = 'App\Library\Scoring\\' . $plugin_name;
    $scoring = App::make($class);

    $data = $scoring->get_score_for_artifact($ArtifactsId);
    return $this->api_response( $data );
  }

  //
  // Get all scores for an artifact.
  //
  public function get_scores_for_artifact($ArtifactsId, $plugin_name)
  {
    $class = 'App\Library\Scoring\\' . $plugin_name;
    $scoring = App::make($class);

    $data = $scoring->get_scores_for_artifact($ArtifactsId);
    return $this->api_response( $data );
  }

  //
  // Get scoring data for Portfolio.
  //
  public function get_scores_for_portfolio( $PortfolioId, $plugin_name )
  {
    $class = 'App\Library\Scoring\\' . $plugin_name;
    $scoring = App::make($class);
    $data = [];
    return $this->api_response( $data );
  }

  public function calculate_portfolio_score( $PortfolioId, $plugin_name )
  {
    // Calculate portfolio score and update Portfolios table.
    $class = 'App\Library\Scoring\\' . $plugin_name;
    $scoring = App::make($class);

    $data = $scoring->calculate_portfolio_score( $PortfolioId );
    // $data will contain final score percentage, PASS/FAIL, Standards that failed...maybe.
  }
}

/* End File */
