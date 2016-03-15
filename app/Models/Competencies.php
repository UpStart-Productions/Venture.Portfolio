<?php

namespace App\Models;

use Auth;

class Competencies extends \App\Library\Model
{
  public $joins = [
    [ 'table' => 'Standards', 'left' => 'StandardsId', 'right' => 'CompetenciesStandardsId' ]
  ];


}

/* End File */
