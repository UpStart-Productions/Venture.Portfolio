<?php

namespace App\Models;

use DB;
use App\Helpers\Helpers;
use App\Library\Me;

class PortfolioUserLu extends \App\Library\Model
{
  public $joins = [
    [ 'table' => 'Users', 'left' => 'UsersId', 'right' => 'PortfolioUserLuUserId' ],
    [ 'table' => 'Portfolios', 'left' => 'PortfoliosId', 'right' => 'PortfolioUserLuPortfolioId' ],
    [ 'table' => 'Media', 'left' => 'UsersAvatarId', 'right' => 'MediaId', 'type' => 'left' ]
  ];
}
