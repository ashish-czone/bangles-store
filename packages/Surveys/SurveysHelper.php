<?php

namespace Czone\Surveys;

class SurveysHelper
{
    const GRADE_POOR = 'poor';
    const GRADE_AVERAGE = 'adequate';
    const GRADE_GOOD = 'good';
    const GRADE_VERY_GOOD = 'very-good';

    public static function getGrade($points){
        if($points < 55){
            return static::GRADE_POOR;
        }else if($points >= 55 && $points < 70){
            return static::GRADE_AVERAGE;
        }else if($points >= 70 && $points < 85){
            return static::GRADE_GOOD;
        }else if($points >= 85){
            return static::GRADE_VERY_GOOD;
        }
    }
}