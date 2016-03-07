<?php 

namespace App\Http\Controllers\Api\V1;

use DB;
use App;
use Mail;
use Hash;
use Validator;
use App\Library\Me;
	
class PTypes extends \App\Library\ApiController
{	
  public $validation_create = [
  'PTypesTitle' => 'required',
  'PTypesBody' => 'required',
  'PTypesStartDate' => 'required|date',
  'PTypesEndDate' => 'required|date'
  ];

  public $validation_update = [
  'PTypesTitle' => 'required',
  'PTypesBody' => 'required',
  'PTypesStartDate' => 'required|date',
  'PTypesEndDate' => 'required|date'
  ];

  public $validation_message = [
  'PTypesBody.required' => 'The body field is required.',
  'PTypesTitle.required' => 'The title field is required.',
  'PTypesStartDate.date' => 'The start date field is not a valid date.',
  'PTypesEndDate.date' => 'The end date field is not a valid date.',
  'PTypesStartDate.required' => 'The start date field is required.',
  'PTypesEndDate.required' => 'The end date field is required.',
  ];

  //
  // Select mentors and reviewers for a PType.
  //
  public function attach_user_to_ptype()
  {
    // Is this mentor/reviewer already selected for this PTypeId?
    $new_select_entry = false;
    $entry = (array) DB::table('PTypeUserLu')
      ->where('PTypeUserLuPTypeId', $this->request->input('PTypeUserLuPTypeId'))
      ->where('PTypeUserLuUserId', $this->request->input('PTypeUserLuUserId'))
      ->where('PTypeUserLuUserType', $this->request->input('PTypeUserLuUserType'))
      ->first();
    if(! $entry )
    {
      // Create the entry in PTypeUserLu table.
      $portfolio_id = DB::table('PTypeUserLu')->insertGetId([
        'PTypeUserLuAccountId' => Me::get_account_id(),
        'PTypeUserLuPTypeId' => $this->request->input('PTypeUserLuPTypeId'),
        'PTypeUserLuUserId' => $this->request->input('PTypeUserLuUserId'),
        'PTypeUserLuUserType' => $this->request->input('PTypeUserLuUserType'),
        'PTypeUserLuUpdatedAt' => date('Y-m-d G:i:s'),
        'PTypeUserLuCreatedAt' => date('Y-m-d G:i:s')
      ]);
      $new_select_entry = true;

      // TODO: Send email to mentor/reviewer notifying them that they
      // have been added to the ptype.  Also, add notification to their acct.
    }

    return $this->api_response([ 'new_select_entry' => $new_select_entry ]);
  }

  //
  // Remove mentors and reviewers from a PType.
  //
  public function remove_user_from_ptype()
  {
  }

  //
  // Get all candidates for a given PTypeId.
  // TODO: Exclude candidates that have already been selected.
  //
  public function get_candidates_for_ptype( $ptype_id )
  {
    $portfolios_model = App::make('App\Models\Portfolios');
    $candidates = $portfolios_model->get_candidates_for_ptype( $ptype_id );
    return $this->api_response( $candidates );
  }

  //
  // Get all reviewers for a given PTypeId.
  // TODO: Exclude reviewers that have already been selected.
  //
  public function get_reviewers_for_ptype( $ptype_id )
  {
    $ptype_userlu_model = App::make('App\Models\PTypeUserLu');
    $reviewers = $ptype_userlu_model->get_ptype_users( 'Reviewer', $ptype_id );
    return $this->api_response( $reviewers );
  }

  //
  // Get all mentors for a given PTypeId.
  // TODO: Exclude mentors that have already been selected.
  //
  public function get_mentors_for_ptype( $ptype_id )
  {
    $ptype_userlu_model = App::make('App\Models\PTypeUserLu');
    $mentors = $ptype_userlu_model->get_ptype_users( 'Mentor', $ptype_id );
    return $this->api_response( $mentors );
  }

  //
  // Get PType stats
  //
  public function get_ptype_stats( $ptype_id )
  {
    $ptypes_model = App::make('App\Models\PTypes');
    $data = $ptypes_model->get_ptype_stats( $ptype_id );

    return $this->api_response( $data );
  }

}

/* End File */
