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

    public function get_standards_with_competencies( $id )
    {
      $standards_model = App::make('App\Models\Standards');
      $data = $standards_model->get_standards_with_competencies( $id );
      //print_r($data);
      $standardsId = '0';
      $new_data = [];
      $j = 0;
      foreach ( $data as $key => $value )
      {
        if ( $value->StandardsId != $standardsId )
        {
          $new_data[$key]['StandardsId'] = $value->StandardsId;
          $new_data[$key]['StandardsTitle'] = $value->StandardsTitle;
          $new_data[$key]['Competencies'] = [];
          $standardsId = $value->StandardsId;
          $j = 0;
        }

        $new_data[$key]['Competencies'][] = $value->CompetenciesTitle;
        $j++;
      }
      return $this->api_response($new_data);
    }
}

/* End File */
