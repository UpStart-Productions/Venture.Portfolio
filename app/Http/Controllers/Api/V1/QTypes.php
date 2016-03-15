<?php

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;

class QTypes extends \App\Library\ApiController
{
	public $validation_create = [
    'QTypesLabel' => 'required',
    'QTypesType' => 'required',
    'QTypesWhich' => 'required'    
	];

	public $validation_update = [
    'QTypesLabel' => 'required',
    'QTypesType' => 'required'    
	];

	public $validation_message = [];
}

/* End File */
