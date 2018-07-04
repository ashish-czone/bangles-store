<?php

namespace Czone\Surveys;

class SurveysConstants
{

    const PERM_SURVEYS_CREATE = 'surveys.create';
	const PERM_SURVEYS_UPDATE  =   'surveys.update';
	const PERM_SURVEYS_DELETE  =   'surveys.delete';
	const PERM_SURVEYS_VIEW    =   'surveys.view';


    const PERM_SURVEY_ATTEMPTS_CREATE = 'survey_attempts.create';
    const PERM_SURVEY_ATTEMPTS_UPDATE  =   'survey_attempts.update';
    const PERM_SURVEY_ATTEMPTS_DELETE  =   'survey_attempts.delete';
    const PERM_SURVEY_ATTEMPTS_VIEW    =   'survey_attempts.view';
    const PERM_SURVEY_ATTEMPTS_SUBMISSION    =   'survey_attempts.submission';
    const PERM_SURVEY_ATTEMPTS_UPDATE_STATUS    =   'survey_attempts.updateStatus';
    const PERM_SURVEY_ATTEMPTS_REPORT    =   'survey_attempts.report';

	const PERM_SURVEY_CATEGORY_CREATE   =   'survey_categories.create';
	const PERM_SURVEY_CATEGORY_UPDATE   =   'survey_categories.update';
	const PERM_SURVEY_CATEGORY_DELETE   =   'survey_categories.delete';
	const PERM_SURVEY_CATEGORY_VIEW     =   'survey_categories.view';

	public static function getPermissions()
	{
		return [

			self::PERM_SURVEYS_CREATE  =>  'Create new surveys',
			self::PERM_SURVEYS_UPDATE  =>  'Edit surveys',
			self::PERM_SURVEYS_DELETE  =>  'Delete surveys',
			self::PERM_SURVEYS_VIEW    =>  'View surveys',

            self::PERM_SURVEY_ATTEMPTS_CREATE  =>  'Create new survey attempts',
            self::PERM_SURVEY_ATTEMPTS_UPDATE  =>  'Edit survey attempts',
            self::PERM_SURVEY_ATTEMPTS_DELETE  =>  'Delete survey attempts',
            self::PERM_SURVEY_ATTEMPTS_VIEW    =>  'View survey attempts',
            self::PERM_SURVEY_ATTEMPTS_SUBMISSION => 'Survey Attempt Submission',
            self::PERM_SURVEY_ATTEMPTS_UPDATE_STATUS => 'Update Status of Survey Attempt',
            self::PERM_SURVEY_ATTEMPTS_REPORT => 'View survey reports',
		];
	}

}