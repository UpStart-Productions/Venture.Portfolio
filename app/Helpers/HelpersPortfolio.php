<?php

namespace App\Helpers;

use DB;
use Auth;

//
// Some helper methods used with portfolios.
//
class HelpersPortfolio
{
  /**
   * competency_completion: return the completion status of a
   *     competency
   * @param  int $comp_id CompetencyId
   * @param  int $portfolio_id PortfolioId
   * @return string $completion_status 'complete', 'partial', 'na', 'incomplete'
   */
  public static function competency_completion( $comp_id, $portfolio_id )
  {
    // Get competency record
    $comp_model = App::make('App\Models\Competencies');
    $comp_model->set_col( 'CompetenciesId', $comp_id );
    $competency = $comp_model->get();

    // Get artifact that addresses this competency
    $artifact_model = App::make('App\Models\Artifacts');
    $artifact = $artifact_model->get_artifact_for_competency( $comp_id, $portfolio_id );

    return $completion_status;
  }

  /**
   * standard_completion: return the completion status of a
   *     standard
   * @param  int $standard_id StandardId
   * @return string $completion_status 'complete', 'partial', 'na', 'incomplete'
   */
  public static function competency_completion( $standard_id )
  {
    return $completion_status;
  }

  /**
   * get_competency_files: return an array of files
   *     associated with a competency
   * @param  int $comp_id CompetencyID
   * @return array $files_array [Filename, FileId, FileType, FileSize]
   */
  public static function get_competency_files( $comp_id )
  {
    return $files_array;
  }
}
