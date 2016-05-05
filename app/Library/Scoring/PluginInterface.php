<?php
  
namespace App\Library\Scoring;
  
interface PluginInterface
{
  public function score_artifact($ArtifactsId, $post);
}

/* End File */