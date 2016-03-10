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
    $artifact_complete = 'incomplete';

    if ( empty( $artifact ) )
    {
      return $artifact_complete;
    } else {
      // If artifact has at least one document, we'll call it partially complete
      if ( isset($artifact['Media']) && count($artifact['Media']) > 0 )
      {

        $artifact_complete = 'partially-complete';
      }

      // Check for entirely complete.
      //$artifact_complete = true;
    }

    return $artifact_complete;
  }
}
