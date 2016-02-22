<?php 

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;
	
class ArtifactExtraElements extends \App\Library\ApiController
{	
	public $validation_create = [
    'ArtifactExtraElementsLabel' => 'required',
    'ArtifactExtraElementsType' => 'required'
	];
	
	public $validation_update = [	
    'ArtifactExtraElementsLabel' => 'required',
    'ArtifactExtraElementsType' => 'required'      	
	];
	
	public $validation_message = []; 
}

/* End File */
