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
   * is_artifact_complete: determines if an artifact is complete.
   * @param  array $artifact Complete artifact array with files and
   *     extra questions.
   * @return boolean $artifact_complete
   */
  public static function is_artifact_complete( $artifact )
  {
    $artifact_complete = false;

    if ( empty( $artifact ) )
    {
      return $artifact_complete;
    } else {
      // TODO: See if this artifact has at least one file and if all questions are answered.
      $artifact_complete = true;

      // TODO: We also need to figure out partially complete.
    }

    return $artifact_complete;
  }
}
