<?php

namespace App\Models;

use App;
use Auth;

class Standards extends \App\Library\Model
{
  public $joins = [];
<<<<<<< HEAD

  public function get_standards_with_competencies( $pTypeId )
  {
    $data = DB::query("
      SELECT * FROM Standards S
      JOIN Competencies C ON C.CompetenciesStandardsId = S.StandardsId
      WHERE
      StandardsPTypesId = $pTypeId
      ORDER BY S.StandardsOrder, C.CompetenciesOrder
    ");

    return $data;
=======

  //
  // Delete by id.
  //
  public function delete_by_id($id)
  {
    // First we delete any related Competencies
    $competencies_model = App::make('App\Models\Competencies');

    $competencies_model->set_col('CompetenciesStandardsId', $id);
    foreach($competencies_model->get() AS $key => $row)
    {
      $competencies_model->delete_by_id($row['CompetenciesId']);
    }

    return parent::delete_by_id($id);
>>>>>>> origin/master
  }
}

/* End File */
