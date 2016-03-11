<?php

namespace App\Models;

use App;
use DB;
use App\Helpers\Helpers;
use App\Library\Me;

class MessageRecipientLu extends \App\Library\Model
{
  public $joins = [
    [ 'table' => 'Messages', 'left' => 'MessagesId', 'right' => 'MessageRecipientLuMessageId' ],
    [ 'table' => 'Users', 'left' => 'MessagesUserId', 'right' => 'UsersId' ],
    [ 'table' => 'Media', 'left' => 'UsersAvatarId', 'right' => 'MediaId', 'type' => 'left' ]
  ];
}

/* End File */
