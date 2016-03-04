<?php
namespace App\Models;

use DB;
use App;
use App\Helpers\Helpers;

class PTypeUserLu extends \App\Library\Model
{
  public $joins = [];

  //
  // Get users for a ptype. user_type: Mentor | Reviewer
  //
  public function get_ptype_users( $user_type, $ptypeid )
  {
    $portfolio_user_lu_model = App::make('App\Models\PortfolioUserLu');

    $data = DB::table('PTypeUserLu')
      ->leftJoin( 'Users', 'UsersId', '=', 'PTypeUserLuUserId' )
      ->where('PTypeUserLuPTypeId', $ptypeid)
      ->where('PTypeUserLuUserType', $user_type)
      ->orderBy( 'UsersLastName', 'ASC' )
      ->get();

    $new_data = [];
    $data = Helpers::objToArray( $data );
    foreach ( $data as $item )
    {
      // Get candidates assigned to this mentor or reviewer ( $userid, $user_type, $ptypeid )
      $assigned_candidates = $portfolio_user_lu_model->get_portfolios_assigned_to_user( $item['PTypeUserLuUserId'], $user_type, $ptypeid );

      $assigned_candidates_string = '';
      foreach ( Helpers::objToArray( $assigned_candidates ) as $candidate )
      {
        $assigned_candidates_string .= $candidate['UsersFirstName'] . ' ' . $candidate['UsersLastName'] . ', ';
      }
      // Remove trailing comma
      $assigned_candidates_string = rtrim( $assigned_candidates_string, ', ');

      $item['Assigned_candidates'] = $assigned_candidates;
      $item['Assigned_candidates_string'] = $assigned_candidates_string;
      $new_data[] = $item;
    }

    return $new_data;
  }

  //
  // Get users assigned to a candidate: Mentors and Reviewers.
  // Not sure why this is here...I think we're doing this somewhere else.
  //
  public function get_assigned_users( $userid, $ptypeid )
  {
    $data = DB::table('PTypeUserLu')
      ->leftJoin( 'Users', 'UsersId', '=', 'PTypeUserLuUserId' )
      ->where('PTypeUserLuPTypeId', $ptypeid)
      ->where('PTypeUserLuUserType', $user_type)
      ->orderBy( 'UsersLastName', 'ASC' )
      ->get();
    return $data;
  }
}

/* End File */
