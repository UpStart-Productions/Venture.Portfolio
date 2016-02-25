<?php

namespace App\Models;

use Auth;
use App;

class Portfolios extends \App\Library\Model
{
  public $joins = [
    [ 'table' => 'PTypes', 'left' => 'PTypesId', 'right' => 'PortfoliosPTypeId' ]
  ];
  
  //
  // Get.
  //
  public function get()
  {
    // Only admins see all ports
    if(Auth::user()->AcctUsersLuAdmin != 'Yes')
    {
      $this->set_col('PortfoliosUserId', Auth::user()->UsersId);
    }
    
    return parent::get();
  }

  /**
   * calculate_portfolio_progress: Find all standards and competencies
   *     for a portfolio, run through them and calculate their completion
   *     status. Then calculate completion status of entire portfolio and
   *     save to database. This method will return data needed to build
   *     a portfolio menu (e.g. standards and competencies, if they exist)
   * @param  int $portfolio_id Candidate's portfolioId
   * @return array $progress_array
   */
  public function calculate_portfolio_progress( $portfolio_id )
  {

    // Get some portfolio information
    $portfolio = $this->get_by_id( $portfolio_id );
    $ptype_id = $portfolio['PortfoliosPTypeId'];

    // Get standards and competencies for this PType
    $standards_model = App::make('App\Models\Standards');
    $standards_competencies = $standards_model->get_standards_with_competencies( $ptype_id );

    if ( count( $standards_competencies ) > 0 )
    {
      // Only do this if we actually have standards
      foreach ( $standards_competencies as $key => $standard )
      {
        $competencies = [];

        // Only look for competency completion if we have competencies
        if ( count( $standard['Competencies'] ) > 0 )
        {
          foreach ( $standard['Competencies'] as $key2 => $competency )
          {
            /**
             * Get completion data for competency.
             * - If a competency is NOT addressed in any artifact = incomplete
             * - If a competency is addressed in an artifact = partially complete
             * - If a competency is addressed in an artifact AND has at least 1 file (documentation)
             *   AND has additional information AND has responses to ALL extra artifact
             *   questions = complete
            */
            $completion_status = 'incomplete';
            $artifacts_model = App::make('App\Models\Artifacts');
            $artifact = $artifacts_model->get_artifact_for_competency( $competency['Id'], $portfolio_id );

            // TODO: See if this artifact has at least one file and if all questions are answered.
            $competency['Completion'] = $completion_status;
            $competency['Artifact'] = $artifact;

            $competencies[] = $competency;
          }
          $standards_competencies[$key]['Competencies'] = $competencies;

          $standard_completion = 'incomplete';
        } else {
          /**
           * Get completion data for standard.
           * If an artifact is attached to a standard AND has at least 1 file (documentation)
           * AND has additional information AND has responses to
           * ALL extra artifact questions = complete
          */
          // TODO: Get completion data for standards only.
          $standard_completion = 'complete';
        }

        $standards_competencies[$key]['Completion'] = $standard_completion;
      }
      $portfolio_progress_array = $standards_competencies;

      /**
       * Total portfolio progress percentage.
       * (Complete Standards / Total Standards) * 100
       */
      // TODO: Calculate portfolio progress percentage.
      $portfolio_progress_percentage = '38';
      $progress_array['data'] = $portfolio_progress_array;
      $progress_array['PortfolioProgressPercentage'] = $portfolio_progress_percentage;

      return $progress_array;
    } else {
      return 'whatever';
    }

  }
}

/* End File */
