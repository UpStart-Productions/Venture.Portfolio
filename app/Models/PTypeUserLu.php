<?php
namespace App\Models;

use DB;

class PTypeUserLu extends \App\Library\Model
{
  public $joins = [];

  //
  // Get users for a ptype. user_type: Mentor | Reviewer
  //
  public function get_ptype_users( $user_type, $ptypeid )
  {
    $data = DB::table('PTypeUserLu')
      ->leftJoin( 'Users', 'UsersId', '=', 'PTypeUserLuUserId' )
      ->where('PTypeUserLuPTypeId', $ptypeid)
      ->where('PTypeUserLuUserType', $user_type)
      ->orderBy( 'UsersLastName', 'ASC' )
      ->get();

    return $data;
  }

  //
  // Get users assigned to a candidate: Mentors and Reviewers.
  //
  public function get_assigned_users( $userid, $ptypeid )
  {
    // TODO: we need to make this table.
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
