<?php 

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;
use App\Helpers\HelpersPortfolio;

class Standards extends \App\Library\ApiController
{
	public $validation_create = [
    'StandardsTitle' => 'required'	
	];
	
	public $validation_update = [
    'StandardsTitle' => 'required' 	
	];
	
	public $validation_message = []; 

    public function get_standards_with_competencies( $id )
    {
      $standards_model = App::make('App\Models\Standards');
      $data = $standards_model->get_standards_with_competencies( $id );

      return $this->api_response($data);
    }

    private function check_competency_completion( $competency_id )
    {
    }
}

/* End File */
