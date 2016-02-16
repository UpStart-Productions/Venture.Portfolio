<?php

namespace App\Models;

use Auth;

class Portfolios extends \App\Library\Model
{
  public $joins = [
    [ 'table' => 'PTypes', 'left' => 'PTypesId', 'right' => 'PortfoliosPTypeId' ]
  ];
  
  //
  // Get.
  //
  public function get()
  {
    // Only admins see all ports
    if(Auth::user()->AcctUsersLuAdmin != 'Yes')
    {
      $this->set_col('PortfoliosUserId', Auth::user()->UsersId);
    }
    
    return parent::get();
  }
}

/* End File */