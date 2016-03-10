<?php

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Validator;
use App\Library\Me;

class Messages extends \App\Library\ApiController
{
  //
  // Construct.
  //
  public function __construct()
  {
    parent::__construct();

    // Load shared modals
    $this->Messages_model = App::make('App\Models\Messages');
    $this->PortfolioUserLu_model = App::make('App\Models\PortfolioUserLu');
  }

  /**
   * get_my_recipients: get all possible messages recipients for
   * a given user_id
   */
  public function get_my_recipients()
  {
    $recipients = $this->Messages_model->get_my_recipients();
    return $this->api_response( $recipients );
  }
}

/* End File */
