<?php

namespace App\Models;

use App;
use Auth;
use DB;
use App\Helpers\Helpers;

class Artifacts extends \App\Library\Model
{
  public $joins = [];

  public function get_artifact_for_competency( $comp_id, $portfolio_id )
  {
    $data = DB::table('Artifacts')
            ->join('ArtifactsCompetLu', 'ArtifactsCompetLuArtifactId', '=', 'ArtifactsId')
            ->where('ArtifactsCompetLuCompetId', $comp_id)
            ->where('ArtifactsPortfolioId', $portfolio_id)
            ->get();

    // Get any files too...

    return $data;
  }
}

/* End File */
