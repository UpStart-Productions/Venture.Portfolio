<?php

namespace App\Models;

class AcctUsersLu extends \App\Library\Model
{
  public $no_account = true;
  
  public $joins = [
    [ 'table' => 'Users', 'left' => 'AcctUsersLuUserId', 'right' => 'UsersId' ],
    [ 'table' => 'Media', 'left' => 'UsersAvatarId', 'right' => 'MediaId', 'type' => 'left' ]
  ];
}

/* End File */
