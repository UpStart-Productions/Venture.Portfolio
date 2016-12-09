<?php

namespace App\Helpers;

use DB;
use Auth;
use App;

//
// Some helper methods used with portfolios.
//
class HelpersPortfolio
{
  /**
   * is_artifact_complete: determines if an artifact is complete.
   * @param  array $artifact Complete artifact array with files and
   *     extra questions.
   * @return boolean $artifact_complete
   */
  public static function is_artifact_complete( $artifact, $portfolio )
  {
    // Models we're gonna need
    $qtypes = App::make('App\Models\QTypes');
    $qanswers = App::make('App\Models\QAnswers');

    // Default status
    $artifact_complete = 'incomplete';

    // Does this pType have any qTypes?
    $qtypes->set_col( 'QTypesWhich', 'Artifacts' );
    $qtypes->set_col( 'QTypesPTypesId', $portfolio['PTypesId'] );
    $ptype_questions = $qtypes->get();

    if ( empty( $artifact ) )
    {
      return $artifact_complete;
    } else {
      $media_complete = false;

      // We decided to remove Additional Information from the
      // completion algorithm. So, we're setting this variable to true.
      $additional_information_complete = true;

      $questions_complete = false;

      // Do we have at least 1 document?
      if ( isset($artifact['Media']) && count($artifact['Media']) > 0 )
      {
        $media_complete = true;
      }

      // Do we have content for Additional Information?
      if ( !empty( $artifact['ArtifactsBody'] ) )
      {
        $additional_information_complete = true;
      }

      // If this ptype has additional questions and prompts, we
      // need to go a step further in checking for completeness.
      if ( count( $ptype_questions ) > 0 )
      {
        // See if we have any answers for this artifact.
        $qanswers->set_col( 'QAnswersArtifactsId', $artifact['ArtifactsId'] );
        $answers = $qanswers->get();

        if ( count( $answers ) > 0 )
        {
          $answered = 0;
          $required_questions_answered = true;

          foreach ( $answers as $answer )
          {
            // Does this ptype allow for a video response?
            // If so, then let's mark questions complete if we find a video.
            if (
              $portfolio['PTypesAllowVideo'] == 'Yes' &&
              $answer['QTypesType'] == 'video' &&
              !empty( $answer['QAnswersValues']['value'] )
            )
            {
              $questions_complete = true;
              break;
            }

            // Otherwise, let's see if all of our required questions
            // have been answered. A question is answered if [other] is not empty,
            // or if [value] is not empty, or if at least 1 [values] is Yes
            $is_answered = false;

            // So, questions with values[] will ALWAYS have a value. Wee
            // need to do some acrobatics to accurately check for a completed
            // question in this case.
            // If a question has a VALUE and DOES NOT have any VALUES, then
            // it can be considered complete.
            // Otherwise, we check for questions with VALUES below.
            if (
              (
                !empty( $answer['QAnswersValues']['value'] ) &&
                count( $answer['QAnswersValues']['values'] ) == 0
              ) ||
              !empty( $answer['QAnswersValues']['other']
            ))
            {
              $is_answered = true;
            }

            if ( isset( $answer['QAnswersValues']['values'] ) )
            {
              foreach ( $answer['QAnswersValues']['values'] as $val )
              {
                if ( $val == 'Yes' )
                {
                  // This looks ok.
                  $is_answered = true;
                  break;
                }
              }
            }  

            if ( $answer['QTypesRequired'] == 'Yes' && $is_answered == false )
            {
              $required_questions_answered = false;
            }

            if ( $is_answered == true )
            {
              $answered++;
            }

            // Have we reached our answer minumum?
            if ( $portfolio['PTypesMinimumPrompts'] > 0 && $answered < $portfolio['PTypesMinimumPrompts'] )
            {
              $minimum_required_met = false;
            } else {
              $minimum_required_met = true;
            }

            if ( $minimum_required_met == true && $required_questions_answered == true )
            {
              $questions_complete = true;
              break;
            }

          } // end foreach

          if ( $minimum_required_met == true && $required_questions_answered == true )
          {
            $questions_complete = true;
          }
        } else {
          $questions_complete = false;
        }
      } else {
        $questions_complete = true;
      }

      // Now, what's our status?
      if ( $media_complete == true && $additional_information_complete == true && $questions_complete == true )
      {
        $artifact_complete = 'complete';
      } elseif ( !$media_complete && !$additional_information_complete && !$questions_complete ) {
        $artifact_complete = 'incomplete';
      } else {
        $artifact_complete = 'partially-complete';
      }
    }

    return $artifact_complete;
  }
}
