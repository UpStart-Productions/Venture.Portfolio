<?php 

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;
	
class Standards extends \App\Library\ApiController
{	
	public $validation_create = [
    'StandardsTitle' => 'required'	
	];
	
	public $validation_update = [
    'StandardsTitle' => 'required' 	
	];
	
	public $validation_message = []; 
}

/* End File */
