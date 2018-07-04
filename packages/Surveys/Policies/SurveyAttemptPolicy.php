<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 17/04/18
 * Time: 6:11 PM
 */

namespace Czone\Surveys\Policies;


use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Surveys\SurveysConstants;

class SurveyAttemptPolicy extends CrudModelPolicy
{

    public function saveAnswers($user){
        $can = $user->hasPermission(SurveysConstants::PERM_SURVEY_ATTEMPTS_SUBMISSION);
        return $can;
    }

    public function viewClientReport($user){
        $can = $user->hasPermission(SurveysConstants::PERM_SURVEY_ATTEMPTS_REPORT);
        return $can;
    }

    public function viewSubmission($user){
        $can = $user->hasPermission(SurveysConstants::PERM_SURVEY_ATTEMPTS_REPORT);
        return $can;
    }

    public function report($user){
        $can = $user->hasPermission(SurveysConstants::PERM_SURVEY_ATTEMPTS_REPORT);
        return $can;
    }
}