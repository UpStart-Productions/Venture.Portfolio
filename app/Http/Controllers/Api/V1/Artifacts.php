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
  // Get media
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
}

/* End File */
