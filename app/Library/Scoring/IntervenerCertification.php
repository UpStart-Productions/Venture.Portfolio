<?php
  
namespace App\Library\Scoring; 

class IntervenerCertification implements PluginInterface
{
  //
  // We pass in an artifact id and then we score it. 
  // The goal of this function is to place an entry in the ArtifactScores table.
  // $post is the data sent to the server from the scoring pop up.
  //
  public function score_artifact($ArtifactsId, $post)
  {
    // If something goes wrong just return false.
    // return false;
    
    // Do the scoring. Magic here. Then insert into ArtifactScores
    
    // Success! (any data returned here is returned to the browser).
    return [ 'success' => 1 ];
  }
  
}

/* End File */