<?php 

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;
use App\Helpers\Helpers;
	
class Portfolios extends \App\Library\ApiController
{	
  public $validation_create = [];
  public $validation_update = [];
  public $validation_message = [];

  /**
   * get_portfolio_progress: Get the progress of a portfolio by PortfolioId.
   * @param int $portfolio_id PortfolioId
   * @return array $portfolio_progress_array Array of competency progress,
   *     standards progress, and overall portfolio progress
   */
  public function get_portfolio_progress( $portfolio_id )
  {
    // Get some portfolio information
    $portfolio_model = App::make('App\Models\Portfolios');
    $portfolio = $portfolio_model->get_by_id( $portfolio_id );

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

            $artifact = Helpers::objToArray( $artifact );

            // See if this artifact has at least one file and if
            // all questions are answered.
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

          $standard_completion = 'incomplete';
        }

        $standards_competencies[$key]['Completion'] = $standard_completion;
      }

      //print_r($standards_competencies);

      $portfolio_progress_array = $standards_competencies;
      return $this->api_response( $portfolio_progress_array );
    } else {
      return $this->api_response();
    }
  }
}

/* End File */
