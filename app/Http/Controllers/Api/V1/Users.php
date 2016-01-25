<?php 

namespace App\Http\Controllers\Api\V1;
	
class Users extends \Cloudmanic\LaravelApi\Controller
{	
	public $validation_create = [];
	public $validation_update = [];
	
  //
  // Get 
  //
  public function get()
  {
    $test = [
      [ 'UsersId' => 1, 'UsersFirstName' => 'Spicer', 'UsersLastName' => 'Matthews' ],
      [ 'UsersId' => 2, 'UsersFirstName' => 'Jeff', 'UsersLastName' => 'Denton' ],
      [ 'UsersId' => 3, 'UsersFirstName' => 'Steve', 'UsersLastName' => 'Jobs' ]           
    ];
    
    return $this->api_response($test);
  }
  
  //
  // Get user by id.
  //
  public function id($id)
  {
    $test = [
      [ 'UsersId' => 1, 'UsersFirstName' => 'Spicer', 'UsersLastName' => 'Matthews' ],
      [ 'UsersId' => 2, 'UsersFirstName' => 'Jeff', 'UsersLastName' => 'Denton' ],
      [ 'UsersId' => 3, 'UsersFirstName' => 'Steve', 'UsersLastName' => 'Jobs' ]           
    ];
    
    foreach($test AS $key => $row)
    {
      if($row['UsersId'] == $id)
      {
        return $this->api_response($row);         
      }
    }
    
    // Never get here.
    return $this->api_response();    
  }
}

/* End File */