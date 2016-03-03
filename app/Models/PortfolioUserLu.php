<?php

namespace App\Models;

use DB;
use App\Helpers\Helpers;

class PortfolioUserLu extends \App\Library\Model
{
  public $joins = [];

  //
  // Get users (mentors, reviewers) assigned to a candidate (portfolio)
  //
  public function get_users_assigned_to_portfolio( $portfolio_id )
  {
    $data = DB::table('PortfolioUserLu')
      ->leftJoin( 'Users', 'UsersId', '=', 'PortfolioUserLuUserId' )
      ->where('PortfolioUserLuPortfolioId', $portfolio_id)
      ->get();

    return $data;
  }
}
