<?php

namespace App\Http\Controllers\Api\V1;

use DB;
use App;
use Mail;
use Hash;
use Validator;
use App\Library\Me;

class Users extends \App\Library\ApiController
{
	public $validation_create = [
    'UsersFirstName' => 'required',
    'UsersLastName' => 'required',
    'UsersEmail' => 'required|email|part_of_account'
  ];

	public $validation_update = [];

	public $validation_message = [
  	'part_of_account' => 'This user\'s email is already part of this account.'
	];

  //
  // Get all users for an account
  //
  public function get( $user_type = 'all' )
  {
    // Setup models
    $acctuserslu_model = App::make('App\Models\AcctUsersLu');

    // Get The users for this account.
    $acctuserslu_model->set_col('AcctUsersLuAcctId', Me::get_account_id());

    if ( $user_type != 'all' )
    {
      // candidates, mentors, reviewers, admins
      switch ( $user_type )
      {
        case 'candidates':
          $acctuserslu_model->set_col('AcctUsersLuCandidate', 'Yes');
          break;
        case 'mentors';
          $acctuserslu_model->set_col('AcctUsersLuMentor', 'Yes');
          break;
        case 'reviewers';
          $acctuserslu_model->set_col('AcctUsersLuReviewer', 'Yes');
          break;
        case 'admins';
          $acctuserslu_model->set_col('AcctUsersLuAdmin', 'Yes');
          break;
      }
    }

    $acctuserslu_model->set_select([
      'UsersId', 'UsersFirstName', 'UsersLastName', 'UsersEmail',
      'UsersTitle', 'UsersInstitution', 'UsersUpdatedAt', 'UsersCreatedAt',
      'AcctUsersLuReviewer AS IsReviewer', 'AcctUsersLuMentor AS IsMentor', 'AcctUsersLuCandidate AS IsCandidate', 'AcctUsersLuAdmin AS IsAdmin', 'MediaPath AS AvatarPath'
    ]);
    $acctuserslu_model->set_order( 'UsersLastName', 'ASC' );
    $accts = $acctuserslu_model->get();

    // Return happy!
    return $this->api_response($accts);
  }

  //
  // Get one user by id.
  //
  public function id($id)
  {
    $acctuserslu_model = App::make('App\Models\AcctUsersLu');
    $accounts_model = App::make('App\Models\Accounts');
    $media_model = App::make('App\Models\Media');

    $acctuserslu_model->set_col('AcctUsersLuUserId', $id);
    $acctuserslu_model->set_col('AcctUsersLuAcctId', Me::get_account_id());
    $acctuserslu_model->set_select([
      'UsersId', 'UsersFirstName', 'UsersLastName', 'UsersEmail',
      'UsersTitle', 'UsersInstitution', 'UsersUpdatedAt', 'UsersAvatarId', 'UsersCreatedAt',
      'AcctUsersLuReviewer', 'AcctUsersLuMentor', 'AcctUsersLuCandidate', 'AcctUsersLuAdmin'
    ]);
    $user = $acctuserslu_model->get();
    $user = $user[0];

    // Is this user an account owner?
    $is_account_owner = 'No';
    $accounts_model->set_col('AccountsOwnerId', $id);
    $account_owner = $accounts_model->get();

    // Get avatar URL
    $user['UsersAvatarImageUrl'] = 0;
    if ( $user['UsersAvatarId'] > 0 )
    {
      $avatar = $media_model->get_by_id( $user['UsersAvatarId'] );
      $media_model->add_meta_data( $avatar );

      $user['UsersAvatarImageUrl'] = $avatar['Url'];
    }


    if ( count($account_owner) > 0 )
    {
      $is_account_owner = 'Yes';
    }

    $user['AcctUsersLuAdmin'] = $is_account_owner;

    // Return happy!
    return $this->api_response( $user );

  }

  //
  // Get the me object.
  //
  public function me()
  {
    $acctuserslu_model = App::make('App\Models\AcctUsersLu');
    $accounts_model = App::make('App\Models\Accounts');

    $acctuserslu_model->set_col('AcctUsersLuUserId', Me::get_id());
    $acctuserslu_model->set_col('AcctUsersLuAcctId', Me::get_account_id());
    $acctuserslu_model->set_select([
      'UsersId', 'UsersFirstName', 'UsersLastName', 'UsersEmail',
      'UsersTitle', 'UsersInstitution', 'UsersUpdatedAt', 'UsersCreatedAt',
      'AcctUsersLuReviewer AS IsReviewer', 'AcctUsersLuMentor AS IsMentor', 'AcctUsersLuCandidate AS IsCandidate', 'AcctUsersLuAdmin AS IsAdmin'
    ]);
    $user = $acctuserslu_model->get();

    // Is this user an account owner?
    $is_account_owner = 'No';
    $accounts_model->set_col('AccountsOwnerId', Me::get_id());
    $account_owner = $accounts_model->get();

    if ( count($account_owner) > 0 )
    {
      $is_account_owner = 'Yes';
    }

    $user = $user[0];
    $user['IsAccountOwner'] = $is_account_owner;

    // Return happy!
    return $this->api_response( $user );
  }

  //
  // Update user information
  //
  public function update( $id )
  {
    // Update record in Users table
    DB::table('Users')
      ->where( 'UsersId', $id )
      ->update([
        'UsersFirstName' => $this->request->input('UsersFirstName'),
        'UsersLastName' => $this->request->input('UsersLastName'),
        'UsersEmail' => $this->request->input('UsersEmail'),
        'UsersTitle' => $this->request->input('UsersTitle'),
        'UsersInstitution' => $this->request->input('UsersInstitution'),
        'UsersAvatarId' => $this->request->input('UsersAvatarId'),
        'UsersUpdatedAt' => date('Y-m-d G:i:s')
      ]);

    // Update record in AcctUsersLu table (permissions)
    DB::table('AcctUsersLu')
      ->where( 'AcctUsersLuAcctId', Me::get_account_id() )
      ->where( 'AcctUsersLuUserId', $id )
      ->update([
        'AcctUsersLuAdmin' => $this->request->input('AcctUsersLuAdmin'),
        'AcctUsersLuCandidate' => $this->request->input('AcctUsersLuCandidate'),
        'AcctUsersLuMentor' => $this->request->input('AcctUsersLuMentor'),
        'AcctUsersLuReviewer' => $this->request->input('AcctUsersLuReviewer'),
        'AcctUsersLuUpdatedAt' => date('Y-m-d G:i:s')
      ]);

    // Return the new user id.
    return $this->api_response([ 'Id' => $id ]);
  }

  //
  // Add new user to the system.
  //
  public function create()
  {
    $new_user = false;

    // Validate this request.
    if($rt = $this->validate_request('create'))
    {
        return $rt;
    }

    // Success. Now lets deal with the user. First we see if the user is already in the system.
    if(! $user = (array) DB::table('Users')->where('UsersEmail', $this->request->input('UsersEmail'))->first())
    {
      // Insert the user.
      $user_id = DB::table('Users')->insertGetId([
        'UsersFirstName' => $this->request->input('UsersFirstName'),
        'UsersLastName' => $this->request->input('UsersLastName'),
        'UsersEmail' => $this->request->input('UsersEmail'),
        'UsersTitle' => $this->request->input('UsersTitle'),
        'UsersInstitution' => $this->request->input('UsersInstitution'),
        'UsersPassword' => '(Need To Create) :: ' . md5(uniqid()),
        'UsersUpdatedAt' => date('Y-m-d G:i:s'),
        'UsersCreatedAt' => date('Y-m-d G:i:s')
      ]);

      // Get the user.
      $user = (array) DB::table('Users')->where('UsersId', $user_id)->first();

      // Set flag that this is a new user. We send them a welcome email.
      $new_user = true;
    }

    // Now that we have the user lets add them to the account.
    DB::table('AcctUsersLu')->insert([
      'AcctUsersLuAcctId' => Me::get_account_id(),
      'AcctUsersLuUserId' => $user['UsersId'],
      'AcctUsersLuAdmin' => $this->request->input('AcctUsersLuAdmin'),
      'AcctUsersLuCandidate' => $this->request->input('AcctUsersLuCandidate'),
      'AcctUsersLuMentor' => $this->request->input('AcctUsersLuMentor'),
      'AcctUsersLuReviewer' => $this->request->input('AcctUsersLuReviewer'),
      'AcctUsersLuUpdatedAt' => date('Y-m-d G:i:s'),
      'AcctUsersLuCreatedAt' => date('Y-m-d G:i:s')
    ]);

    // Setup sender.
    $sender = [
      'UsersFirstName' => Me::get_id('UsersFirstName'),
      'UsersLastName' => Me::get_id('UsersLastName'),
      'UsersEmail' => Me::get_id('UsersEmail')
    ];

    // Setup object for mailing.
    $mailing = [
      'user' => $user,
      'sender' => $sender,
      'account' => (array) DB::table('Accounts')->where('AccountsId', Me::get_account_id())->first()
    ];

    // If we have a new user send them an email inviting them to set a password.
    if($new_user)
    {
      // Send email
      Mail::send('emails.welcome-set-password', $mailing, function ($message) use ($user) {
        $message->from('support@nationaldb.org', 'Portfolio Support');
        $message->to($user['UsersEmail']);
        $message->subject('Welcome To Your Portfolio Account');
      });
    }

    // Not a new user. They do not have to set their password. Just give them notice they were added.
    if(! $new_user)
    {
      // Send email
      Mail::send('emails.welcome-new-account', $mailing, function ($message) use ($user) {
        $message->from('support@nationaldb.org', 'Portfolio Support');
        $message->to($user['UsersEmail']);
        $message->subject('Welcome To Your Portfolio Account');
      });
    }

    // Return the new user id.
    return $this->api_response([ 'Id' => $user['UsersId'] ]);
  }

  //
  // Delete a record by id.
  //
  public function delete($_id = null)
  {
    // Delete any AcctUsersLu for this account.
    DB::table('AcctUsersLu')
       ->where('AcctUsersLuUserId', $_id)
       ->where('AcctUsersLuAcctId', Me::get_account_id())
       ->delete();

    // Delete any PTypeUserLu for this account.
    DB::table('PTypeUserLu')
       ->where('PTypeUserLuUserId', $_id)
       ->where('PTypeUserLuAccountId', Me::get_account_id())
       ->delete();

    // See if we should delete the user.
    if(! DB::table('AcctUsersLu')->where('AcctUsersLuUserId', $_id)->get())
    {
      DB::table('Users')->where('UsersId', $_id)->delete();
    }

    // Return happy
    return $this->api_response();
  }
}

// Custom validation to see if an email address is already part of an account.
Validator::extend('part_of_account', function($attribute, $value, $parameters, $validator)
{
  // Check to see if this user is already part of the account.
  if(! $user = (array) DB::table('Users')->where('UsersEmail', $value)->first())
  {
    return true;
  }

  if(! DB::table('AcctUsersLu')->where('AcctUsersLuUserId', $user['UsersId'])->first())
  {
    return true;
  }

  return false;
});

/* End File */
