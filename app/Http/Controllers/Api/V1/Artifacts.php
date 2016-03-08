<?php 

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;
	
class Artifacts extends \App\Library\ApiController
{	
	public $validation_create = [];
	public $validation_update = [];
	public $validation_message = []; 
	
  //
  // Get media for an artifact by ArtifactId
  //
  public function get_media($id)
  {
    $artifactmedialu_model = App::make('App\Models\ArtifactMediaLu');
    $artifactmedialu_model->set_col('ArtifactMediaLuArtifactId', $id);
    $media = $artifactmedialu_model->get();
    return $this->api_response($media);
  }
	
  //
  // Add media
  //
  public function add_media(\Illuminate\Http\Request $request)
  {
    $media_id = $request->input('MediaId');
    
    $artifactmedialu_model = App::make('App\Models\ArtifactMediaLu');
    
    // Add the media to the look up table.
    $id = $artifactmedialu_model->insert([
      'ArtifactMediaLuArtifactId' => $request->input('ArtifactsId'),
      'ArtifactMediaLuMediaId' => $request->input('MediaId')
    ]);
    
    // Return happy.
    return $this->api_response([ 'Id' => $id ]);
  }

  //
  // Get artifacts for standard
  //
  public function get_artifacts_for_standard( $portfolioid, $standardid )
  {
    $artifact_model = App::make('App\Models\Artifacts');
    $artifact_model->set_col( 'ArtifactsStandardId', $standardid );
    $artifact_model->set_col( 'ArtifactsPortfolioId', $portfolioid );
    $artifacts = $artifact_model->get();

    $new_data = [];
    foreach ( $artifacts as $artifact )
    {
      $artifactmedialu_model = App::make('App\Models\ArtifactMediaLu');
      $artifactmedialu_model->set_col('ArtifactMediaLuArtifactId', $artifact['ArtifactsId']);
      $media = $artifactmedialu_model->get();
      $artifact['Media'] = $media;
      $new_data[] = $artifact;
    }

    return $this->api_response( $new_data );
  }

}

/* End File */
