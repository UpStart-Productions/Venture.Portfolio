<?php

namespace App\Models;

use App;
use Auth;
use DB;
use App\Helpers\Helpers;

class Artifacts extends \App\Library\Model
{
  public $joins = [];
  
  private $ArtifactsCompetLu_model = null;

  //
  // Construct.
  //
  public function __construct()
  {
    parent::__construct();
    
    // Load shared modals
    $this->ArtifactsCompetLu_model = App::make('App\Models\ArtifactsCompetLu');
  }

  //
  // Artifacts for Competency
  //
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
  
  // --------------------- Helper Functions -------------- //
  
  //
  // Format get.
  //
  public function _format_get(&$data)
  {
    // Add in 
    if(isset($data['ArtifactsId']))
    {
      $this->ArtifactsCompetLu_model->set_col('ArtifactsCompetLuArtifactId', $data['ArtifactsId']);
      $data['Competencies'] = $this->ArtifactsCompetLu_model->get();      
    }
    

  }
}

/* End File */
