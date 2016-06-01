<?php

namespace App\Library\Scoring;

use DB;
use Auth;
use App;
use App\Library\Me;

class IntervenerCertification implements PluginInterface
{
  // Scoring criteria
  private $scoring_obj = [
    'ranks' => [
      'None' => 0,
      'Emerging Mastery' => 1,
      'Proficient' => 2,
      'Advanced' => 3
    ],
    'rank_range' => [
      'None_low' => 0,
      'None_high' => 49,
      'Emerging_low' => 50,
      'Emerging_high' => 74,
      'Proficient_low' => 75,
      'Proficient_high' => 89,
      'Advanced_low' => 90,
      'Advanced_high' => 100
    ],
    'demonstration_competencies_rate' => 0.6,
    'explanation_rate' => 0.4
  ];

  //
  // Construct.
  //
  public function __construct()
  {
    // Load shared modals
    $this->ArtifactScores_model = App::make('App\Models\ArtifactScores');
    $this->Portfolios_model = App::make('App\Models\Portfolios');
    $this->Users_model = App::make('App\Models\Users');
  }

  //
  // We pass in an artifact id and then we score it.
  // The goal of this function is to place an entry in the ArtifactScores table.
  // $post is the data sent to the server from the scoring pop up.
  //
  public function score_artifact($ArtifactsId, $post)
  {
    // If something goes wrong just return false.
    // return false;

    // Do the scoring. Magic here.
    $score = $this->_score_artifact( $post );
    // Determine Inter-Observer Agreement based on score
    $ioa = $this->_determine_ioa_artifact( $score, $ArtifactsId );

    // Does this reviewer already have a score for this artifact?
    // If so, DELETE existing score entry.
    // -------
    DB::table('ArtifactScores')
      ->where('ArtifactScoresReviewerId', Me::get('UsersId'))
      ->where('ArtifactScoresArtifactId', $ArtifactsId)
      ->delete();

    // Then insert into ArtifactScores
    $score_id = DB::table('ArtifactScores')->insertGetId([
      'ArtifactScoresAccountId' => Me::get_account_id(),
      'ArtifactScoresPortfolioId' => $post['portfolio_id'],
      'ArtifactScoresReviewerId' => Me::get('UsersId'),
      'ArtifactScoresArtifactId' => $ArtifactsId,
      'ArtifactScoresStandardId' => $post['standard_id'],
      'ArtifactScoresBody' => json_encode( $post ),
      'ArtifactScoresScore' => $score,
      'ArtifactScoresIOA' => $ioa,
      'ArtifactScoresUpdatedAt' => date('Y-m-d G:i:s'),
      'ArtifactScoresCreatedAt' => date('Y-m-d G:i:s')
    ]);

    // Calculate overall portfolio scores.
    $this->_calculate_for_portfolio( $post['portfolio_id'] );

    // Success! (any data returned here is returned to the browser).
    return [ 'score' => $score ];
  }

  //
  // Get artifact score for me, the reviewer
  //
  public function get_score_for_artifact($ArtifactsId)
  {
    $this->ArtifactScores_model->set_col( 'ArtifactScoresArtifactId', $ArtifactsId );
    $this->ArtifactScores_model->set_col( 'ArtifactScoresReviewerId', Me::get('UsersId') );
    $this->ArtifactScores_model->set_col( 'ArtifactScoresStatus', 'Active' );
    $this->ArtifactScores_model->set_limit(1);
    $data = $this->ArtifactScores_model->get();

    // Something might happen here to munge the data before sending to client.

    return $data;
  }

  //
  // Get all scoring data for an artifact (scores from all reviewers)
  //
  public function get_scores_for_artifact($ArtifactsId)
  {
    $this->ArtifactScores_model->set_col( 'ArtifactScoresArtifactId', $ArtifactsId );
    $this->ArtifactScores_model->set_col( 'ArtifactScoresStatus', 'Active' );
    $data = $this->ArtifactScores_model->get();

    // Something might happen here to munge the data before sending to client.

    return $data;
  }

  //
  // Calculate the final score and IOA for a portfolio
  //
  public function _calculate_for_portfolio( $PortfolioId )
  {
    $this->ArtifactScores_model->set_col( 'ArtifactScoresPortfolioId', $PortfolioId );
    $this->ArtifactScores_model->set_order( 'ArtifactScoresStandardId', 'ASC' );
    $scores = $this->ArtifactScores_model->get();

    $standard_id = 0;
    $standard_sum_score = 0;
    $standard_artifact_count = 0;
    $standard_fail_array = [];
    $portfolio_sum_score = 0;
    $ioa_sum_total = 0;
    $failed_standard = false;

    foreach ( $scores as $score )
    {
      if ( $score['ArtifactScoresStandardId'] != $standard_id )
      {
        // Did we pass the last standard?
        if ( $standard_id > 0 )
        {
          $standard_score = $standard_sum_score / $standard_artifact_count;
          if ( $standard_score < $this->scoring_obj['rank_range']['Proficient_low'] )
          {
            $standard_fail_array[] = $standard_id;
            $failed_standard = true;
          }
          $standard_sum_score = 0;
          $standard_artifact_count = 0;
        }
        $standard_id = $score['ArtifactScoresStandardId'];
      }

      // Portfolio sum score.
      $portfolio_sum_score += $score['ArtifactScoresScore'];
      // IOA sum total count.
      if ( $score['ArtifactScoresIOA'] == 'Yes' )
      {
        $ioa_sum_total++;
      }
      // Standard sum score.
      $standard_sum_score += $score['ArtifactScoresScore'];
      $standard_artifact_count++;
    }

    $portfolio_ave_score = number_format(( $portfolio_sum_score / count($scores) ), 0);
    $portfolio_ave_score_text = $this->_determine_score_rank( $portfolio_ave_score );
    $ioa_percentage = ( $ioa_sum_total / count($scores) ) * 100;

    $pass_fail = 'Pass';
    if ( $portfolio_ave_score < $this->scoring_obj['rank_range']['Proficient_low'] || $failed_standard == true )
    {
      $pass_fail = 'Fail';
    }

    // Update the Portfolios table
    DB::table('Portfolios')
    ->where('PortfoliosId', $PortfolioId )
    ->update([
      'PortfoliosScore' => $portfolio_ave_score,
      'PortfoliosScoreText' => $portfolio_ave_score_text,
      'PortfoliosPassFail' => $pass_fail,
      'PortfoliosFailedStandards' => json_encode( $standard_fail_array ),
      'PortfoliosIOAPercentage' => $ioa_percentage,
      'PortfoliosUpdatedAt' => date('Y-m-d G:i:s')
    ]);
  }

  //
  // Determine artifact IOA
  //
  public function _determine_ioa_artifact( $score, $ArtifactsId )
  {
    $ioa = 'No';

    // See if we have another score for this artifact THAT ISN'T MY SCORE.
    $data = DB::table('ArtifactScores')
      ->where( 'ArtifactScoresReviewerId', '<>', Me::get('UsersId') )
      ->where( 'ArtifactScoresArtifactId', $ArtifactsId )
      ->where( 'ArtifactScoresStatus', 'Active' )
      ->get();

    if ( count( $data ) > 0 )
    {
      // If so, we need to determine IOA.  If not, then fuggetaboutit.
      // We have IOA if both reviewers give the artifact a passing (Proficient or Advanced)
      // or failing (None or Emerging) score.
      // So the Proficient low score is the cutoff point.
      $my_score = $score;

      foreach ( $data as $d )
      {
        $their_score = $d->ArtifactScoresScore;

        if (
          (
            $my_score >= $this->scoring_obj['rank_range']['Proficient_low'] &&
            $their_score >= $this->scoring_obj['rank_range']['Proficient_low']
          ) || (
            $my_score < $this->scoring_obj['rank_range']['Proficient_low'] &&
            $their_score < $this->scoring_obj['rank_range']['Proficient_low']
          )
        ) {
          $ioa = 'Yes';

          // Update their IOA data.
          DB::table('ArtifactScores')
          ->where('ArtifactScoresId', $d->ArtifactScoresId )
          ->update([
            'ArtifactScoresIOA' => 'Yes',
            'ArtifactScoresUpdatedAt' => date('Y-m-d G:i:s')
          ]);

          // We got what we're looking for. Let's go home.
          // But first, let's set any non-IOA scores to DISABLED because we only
          // care about scores that have IOA.
          DB::table('ArtifactScores')
          ->where( 'ArtifactScoresArtifactId', $ArtifactsId )
          ->where( 'ArtifactScoresIOA', 'No' )
          ->update([
            'ArtifactScoresStatus' => 'Inactive',
            'ArtifactScoresUpdatedAt' => date('Y-m-d G:i:s')
          ]);

          break;
        }
      }
    }
    return $ioa;
  }

  // ***** HELPER METHODS *****/

  //
  // Score artifact
  //
  public function _score_artifact( $post )
  {
    $scoring_obj = $this->scoring_obj;

    $demonstration_competencies_score = $scoring_obj['ranks'][$post['demonstration_competencies']] * $scoring_obj['demonstration_competencies_rate'];
    $explanation_score = $scoring_obj['ranks'][$post['explanation']] * $scoring_obj['explanation_rate'];

    $total = $demonstration_competencies_score + $explanation_score;
    $score = ( $total / 3 ) * 100;

    return number_format( $score, 2 );
  }

  //
  // Determine score rank
  //
  public function _determine_score_rank( $score )
  {
    if ( $score >= $this->scoring_obj['rank_range']['None_low'] && $score <= $this->scoring_obj['rank_range']['None_high'] )
    { return 'None'; }

    if ( $score >= $this->scoring_obj['rank_range']['Emerging_low'] && $score <= $this->scoring_obj['rank_range']['Emerging_high'] )
    { return 'Emerging'; }

    if ( $score >= $this->scoring_obj['rank_range']['Proficient_low'] && $score <= $this->scoring_obj['rank_range']['Proficient_high'] )
    { return 'Proficient'; }

    if ( $score >= $this->scoring_obj['rank_range']['Advanced_low'] && $score <= $this->scoring_obj['rank_range']['Advanced_high'] )
    { return 'Advanced'; }
  }

  //
  // Determine portfolio Pass/Fail.  If all Standards pass, then portfolio
  // passes.  If 1 standard does not pass with Proficient or Advanced, then
  // the portfolio fails and the candidate needs to improve the failed standards.
  //
  public function _determine_pass_fail( $scores )
  {

  }
}

/* End File */
