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

  //
  // Get candidates (portfolios) assigned to a user (mentor, reviewer)
  //
  public function get_portfolios_assigned_to_user( $userid, $user_type, $ptypeid )
  {
    $data = DB::table('PortfolioUserLu')
      ->leftJoin( 'Portfolios', 'PortfoliosId', '=', 'PortfolioUserLuPortfolioId' )
      ->leftJoin( 'Users', 'UsersId', '=', 'PortfoliosUserId' )
      ->where('PortfolioUserLuUserId', $userid)
      ->where('PortfolioUserLuUserType', $user_type)
      ->where('PortfoliosPTypeId', $ptypeid)
      ->get();

    return $data;
  }
}
