<?php

namespace App\Http\Controllers\Api\V1;

use DB;
use Auth;
use App;
use Mail;
use Hash;
use Cache;
use Storage;
use Validator;
use App\Library\Me;

class Contact extends \App\Library\ApiController
{

  //
  // Construct.
  //
  public function __construct()
  {
    parent::__construct();

    // Load shared modals
    $this->Contact_model = App::make('App\Models\Contact');
    $this->AcctUsersLu_model = App::make('App\Models\AcctUsersLu');
  }

  //
  // Add new contact form entry.
  //
  public function create()
  {
    DB::table('Contact')->insert([
      'ContactAccountId' => Me::get_account_id(),
      'ContactUsersId' => Me::get('UsersId'),
      'ContactBody' => $this->request->input('ContactBody'),
      'ContactUpdatedAt' => date('Y-m-d G:i:s'),
      'ContactCreatedAt' => date('Y-m-d G:i:s')
    ]);

    // Send email message to account admins.
    $this->AcctUsersLu_model->set_col( 'AcctUsersLuAdmin', 'Yes' );
    $this->AcctUsersLu_model->set_col( 'AcctUsersLuAcctId', Me::get_account_id() );
    $admins = $this->AcctUsersLu_model->get();

    foreach ( $admins as $admin )
    {
      // Setup object for mailing.
      $mailing = [
        'user' => $admin,
        'sender' => Me::get(),
        'message_text' => $this->request->input('ContactBody')
      ];
      // Send email
      Mail::send('emails.send-contact-message', $mailing, function ($message) use ($admin) {
        $message->from('support@nationaldb.org', 'Portfolio Support');
        $message->to( $admin['UsersEmail'] );
        $message->subject('Contact Form Message');
      });
    }
  }

  //
  // Get all contact entries for an account.
  //
  public function get()
  {
    $this->Contact_model->set_col( 'ContactAccountId', Me::get_account_id() );
    $this->Contact_model->set_order( 'ContactCreatedAt', 'DESC' );
    $contacts = $this->Contact_model->get();

    return $this->api_response( $contacts );
  }
}
