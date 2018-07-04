<?php

namespace Czone\Questionnaire\Policies;

use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Questionnaire\QuestionnaireConstants;

class QuestionPolicy extends CrudModelPolicy
{

	public function updatePosition($user){
		$permission = QuestionnaireConstants::PERM_QUESTIONS_UPDATE;
		return $user->hasPermission($permission);
	}

	public function filterQuestions($user)
	{
		$permission = QuestionnaireConstants::PERM_QUESTIONS_VIEW;
		return $user->hasPermission($permission);
	}

}