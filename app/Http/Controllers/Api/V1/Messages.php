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
    $recipients = $this->Messages_model->get_my_recipients( Me::get_id() );
    return $this->api_response( $recipients );
  }

  /**
   * send: add a message to the database
   */
  public function send()
  {
    $message_id = DB::table('Messages')->insertGetId([
      'MessagesAccountId' => Me::get_account_id(),
      'MessagesPTypeId' => $this->request->input('MessagesPTypeId'),
      'MessagesArtifactId' => $this->request->input('MessagesArtifactId'),
      'MessagesUserId' => Me::get_id(),
      'MessagesTitle' => $this->request->input('MessagesTitle'),
      'MessagesBody' => $this->request->input('MessagesBody'),
      'MessagesReplyToId' => $this->request->input('MessagesReplyToId'),
      'MessagesUpdatedAt' => date('Y-m-d G:i:s'),
      'MessagesCreatedAt' => date('Y-m-d G:i:s')
    ]);

    // Insert message recipients
    foreach ( $this->request->input('MessageRecipients') as $recip_id )
    {
      DB::table('MessageRecipientLu')->insertGetId([
        'MessageRecipientLuAccountId' => Me::get_account_id(),
        'MessageRecipientLuMessageId' => $message_id,
        'MessageRecipientLuUserId' => $recip_id,
        'MessageRecipientLuUpdatedAt' => date('Y-m-d G:i:s'),
        'MessageRecipientLuCreatedAt' => date('Y-m-d G:i:s')
      ]);
    }

  }

  /**
   * get_messages: get messages for user
   */
  public function get_messages( $start = 0, $limit = 10)
  {
    // Get messages that I sent with replies
    // Get messages sent to me with replies
    // If message references an artifact, get the artifact data too
    $messages = $this->Messages_model->get_messages( $start, $limit );
    return $this->api_response( $messages );
  }
}

/* End File */
