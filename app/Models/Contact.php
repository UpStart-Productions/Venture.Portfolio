<?php

namespace App\Models;

use Auth;

class Contact extends \App\Library\Model
{
  public $joins = [
    [ 'table' => 'Users', 'left' => 'UsersId', 'right' => 'ContactUsersId' ]
  ];
}

/* End File */
