<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 17/4/18
 * Time: 4:59 PM
 */

namespace Czone\Surveys\Policies;


use Czone\Core\Api\Policies\ChildCrudModelPolicy;
use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Surveys\Models\Survey;

class SurveyCategoryPolicy extends ChildCrudModelPolicy  {

	protected $parentModel = Survey::class;
}