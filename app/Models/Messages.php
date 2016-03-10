<?php

namespace App\Models;

use App;
use Auth;
use DB;
use App\Helpers\Helpers;
use App\Library\Me;

class Messages extends \App\Library\Model
{
  //
  // Construct.
  //
  public function __construct()
  {
    parent::__construct();

    // Load shared modals
    $this->AcctUsersLu_model = App::make('App\Models\AcctUsersLu');
  }

  public function get_my_recipients( $user_id = null )
  {
    // What type of user are we?
    // This determines who our recipients are.
    if ( Me::get('AcctUsersLuAdmin') == 'Yes' )
    {
      // Everyone in the account is a potential recipient.
      $this->AcctUsersLu_model->set_col('AcctUsersLuAcctId', Me::get_account_id());
      $this->AcctUsersLu_model->set_select([
        'UsersId', 'UsersFirstName', 'UsersLastName', 'UsersEmail',
        'AcctUsersLuReviewer AS IsReviewer', 'AcctUsersLuMentor AS IsMentor', 'AcctUsersLuCandidate AS IsCandidate', 'AcctUsersLuAdmin AS IsAdmin', 'MediaPath AS AvatarPath'
      ]);
      $this->AcctUsersLu_model->set_order( 'UsersLastName', 'ASC' );
      $recipients = $this->AcctUsersLu_model->get();

      return $recipients;
    }
  }
}

/* End File */
