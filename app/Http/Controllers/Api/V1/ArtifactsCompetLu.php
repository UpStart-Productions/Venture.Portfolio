<?php 

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;
	
class ArtifactsCompetLu extends \App\Library\ApiController
{	
	public $validation_create = [];
	public $validation_update = [];
	public $validation_message = []; 
}

/* End File */
