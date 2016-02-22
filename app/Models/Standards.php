<?php

namespace App\Models;

use Auth;

class Standards extends \App\Library\Model
{
  public $joins = [];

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
  }
}

/* End File */
