<?php

namespace App\Models;

class PTypes extends \App\Library\Model
{
  public $joins = [];
  
  //
  // Insert...
  //
  public function insert($data)
  {
    $this->_data_munge_post_update($data);
    return parent::insert($data);
  }

  //
  // Update...
  //
  public function update($data, $id)
  {
    $this->_data_munge_post_update($data);
    return parent::update($data, $id);
  }
  
  // -------------- Private Helpers ---------------- //
  
  //
  // Deal with data on update / insert
  //
  private function _data_munge_post_update(&$data)
  {
    // Format start date.
    if(isset($data['PTypesStartDate']))
    {
      $data['PTypesStartDate'] = date('Y-m-d', strtotime($data['PTypesStartDate']));
    }

    // Format end date.
    if(isset($data['PTypesEndDate']))
    {
      $data['PTypesEndDate'] = date('Y-m-d', strtotime($data['PTypesEndDate']));
    }
    
    // We have to do because of the odd ball switches on the ui.
    $toggles = [ 'PTypesMentor', 'PTypesViewScores', 'PTypesSharing' ];
    foreach($toggles AS $key => $row)
    {
      if(isset($data[$row]) && ($data[$row] == 1))
      {
        $data[$row] = 'Yes';
      } else
      {
        $data[$row] = 'No';
      }      
    }    
  }
}

/* End File */