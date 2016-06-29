<?php

namespace App\Models;

use App;
use Auth;
use DB;

class ArtifactScores extends \App\Library\Model
{
  public $joins = [
    [ 'table' => 'Users', 'left' => 'ArtifactScoresReviewerId', 'right' => 'UsersId' ]
  ];
}
