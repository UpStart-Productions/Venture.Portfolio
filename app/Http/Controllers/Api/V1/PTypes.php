<?php 

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;
	
class PTypes extends \App\Library\ApiController
{	
	public $validation_create = [
    'PTypesTitle' => 'required',
    'PTypesBody' => 'required',
    'PTypesStartDate' => 'required|date',
    'PTypesEndDate' => 'required|date'  	
	];
	
	public $validation_update = [
    'PTypesTitle' => 'required',
    'PTypesBody' => 'required',
    'PTypesStartDate' => 'required|date',
    'PTypesEndDate' => 'required|date'  	
	];
	
	public $validation_message = [
  	'PTypesBody.required' => 'The body field is required.',
  	'PTypesTitle.required' => 'The title field is required.',  
  	'PTypesStartDate.date' => 'The start date field is not a valid date.',
  	'PTypesEndDate.date' => 'The end date field is not a valid date.', 
  	'PTypesStartDate.required' => 'The start date field is required.',
  	'PTypesEndDate.required' => 'The end date field is required.',   	   		
	];		
}

/* End File */