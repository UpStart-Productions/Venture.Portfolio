<?php

namespace App\Models;

use App;
use Auth;
use DB;

class Artifacts extends \App\Library\Model
{
  public $joins = [];

  public function get_artifact_for_competency( $comp_id, $portfolio_id )
  {
    $data = DB::select( DB::raw("
      SELECT * FROM Artifacts A
      LEFT JOIN ArtifactsCompetLu ACL ON ACL.ArtifactsCompetLuArtifactId = A.ArtifactsId
      WHERE
      ACL.ArtifactsCompetLuCompetId = $comp_id AND
      A.ArtifactsPortfolioId = $portfolio_id
    ") );

    // Get any files too...

    return $data;
  }
}

/* End File */
