<?php 

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;
	
class Competencies extends \App\Library\ApiController
{	
	public $validation_create = [
    'CompetenciesTitle' => 'required'	
	];
	
	public $validation_update = [
    'CompetenciesTitle' => 'required' 	
	];
	
	public $validation_message = []; 
}

/* End File */
