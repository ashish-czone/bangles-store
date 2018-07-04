<?php

namespace Czone\Questionnaire;

class QuestionnaireConstants
{

    const PERM_QUESTIONS_CREATE = 'questions.create';

	const PERM_QUESTIONS_UPDATE  =   'questions.update';
	const PERM_QUESTIONS_DELETE  =   'questions.delete';
	const PERM_QUESTIONS_VIEW    =   'questions.view';

	public static function getPermissions()
	{
		return [
			self::PERM_QUESTIONS_CREATE  =>  'Create new questions',
			self::PERM_QUESTIONS_UPDATE  =>  'Edit questions',
			self::PERM_QUESTIONS_DELETE  =>  'Delete questions',
			self::PERM_QUESTIONS_VIEW    =>  'View questions'
		];
	}

}