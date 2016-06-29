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
    $this->Artifacts_model = App::make('App\Models\Artifacts');
    $this->Portfolios_model = App::make('App\Models\Portfolios');
    $this->Standards_model = App::make('App\Models\Standards');
    $this->PTypes_model = App::make('App\Models\PTypes');
  }

  //
  // Score artifact
  //
  public function score($ArtifactsId)
  {
    $class = 'App\Library\Scoring\\' . $this->request->input('plugin_name');
    $scoring = App::make($class);

    // Update portfolio status to In Review
    $portfolio_id = $this->request->input('portfolio_id');
    $this->Portfolios_model->update_portfolio_status( $portfolio_id, 'In Review' );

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
  // See if portfolio has any scores.
  //
  public function check_for_scores( $PortfolioId )
  {
    $this->ArtifactScores_model->set_col( 'ArtifactScoresPortfolioId', $PortfolioId );
    $this->ArtifactScores_model->set_col( 'ArtifactScoresStatus', 'Active' );
    $data = $this->ArtifactScores_model->get();
    return $this->api_response( $data );
  }

  //
  // get_scores_for_portfolio
  //
  public function get_scores_for_portfolio( $portfolio_id, $ptypes_id )
  {
    // Get PType information
    $ptype = $this->PTypes_model->get_by_id( $ptypes_id );
    $plugin_name = $ptype['PTypesScoringPlugin'];

    $class = 'App\Library\Scoring\\' . $plugin_name;
    $scoring = App::make($class);

    $this->Standards_model->set_col( 'StandardsPTypesId', $ptypes_id );
    $this->Standards_model->set_order( 'StandardsOrder', 'ASC' );
    $standards = $this->Standards_model->get();

    $new_data = [];
    foreach ( $standards as $key => $standard )
    {
      // Get artifacts for this standard
      $this->Artifacts_model->set_col( 'ArtifactsStandardId', $standard['StandardsId'] );
      $this->Artifacts_model->set_col( 'ArtifactsPortfolioId', $portfolio_id );
      $artifacts = $this->Artifacts_model->get();

      $new_artifacts = [];
      foreach ( $artifacts as $key => $artifact )
      {
        // Get formatted scores.
        $data = $scoring->get_scores_for_artifact($artifact['ArtifactsId']);
        $artifact['Scores'] = $data;

        $artifact['ScoringError'] = 'No';
        $standard['ScoringError'] = 'No';
        foreach ( $data as $d )
        {
          if ( $d['ArtifactScoresError'] == 'Yes' )
          {
            $artifact['ScoringError'] = 'Yes';
            $standard['ScoringError'] = 'Yes';
            break;
          }
        }

        $new_artifacts[] = $artifact;
      }
      $standard['Artifacts'] = $new_artifacts;
      $new_data[] = $standard;
    }
    return $this->api_response( $new_data );
  }

  //
  // calculate_portfolio_score
  //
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
