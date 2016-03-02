<?php

namespace App\Models;

class Media extends \App\Library\Model
{
  //
  // Add Meta Data.
  //
  public function add_meta_data(&$data)
  {
    $data['Url'] = url('/api/media/file/' . $data['MediaId'] . '/' . basename($data['MediaPath']));
    
    // Add a type
    if(isset($data['MediaType']))
    {
      switch($data['MediaType'])
      {
        case 'image/png':
        case 'image/gif':        
        case 'image/jpg':
        case 'image/jpeg':                
          $data['Type'] = 'image';
        break;
        
        case 'application/pdf':                
          $data['Type'] = 'pdf';
        break;        
      }
    }
  }
}

/* End File */