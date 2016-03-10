<?php

namespace App\Models;

use DB;
use App\Helpers\Helpers;
use App\Library\Me;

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
  // for a given PTypeId. This is specifically for the Portfolio Manager view.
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

  //
  // Get all candidates (portfolios) assigned to a user (mentor, reviewer)
  // account. This is for the mentor|reviewer dashboard view.
  //
  public function get_portfolios_assigned_to_user_account( $user_type )
  {
    $data = DB::table('PortfolioUserLu')
      ->leftJoin( 'Portfolios', 'PortfoliosId', '=', 'PortfolioUserLuPortfolioId' )
      ->leftJoin( 'Users', 'UsersId', '=', 'PortfoliosUserId' )
      ->where( 'PortfolioUserLuUserId', Me::get_id() )
      ->where('PortfolioUserLuAccountId', Me::get_account_id() )
      ->where('PortfolioUserLuUserType', $user_type )
      ->get();

    return $data;
  }
}
