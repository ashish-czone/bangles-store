<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 7/4/18
 * Time: 3:12 PM
 */

namespace Czone\Core\Api\Policies;

/**
IF A MODEL IS CHILD OF ANOTHER MODEL AND WANTS PERMISSIONS OF PARENT MODEL FOR OPERATIONS
 * THEN INHERIT CHILDCRUDMODEL POLICY
 **/

class ChildCrudModelPolicy extends CrudModelPolicy {

	protected $parentModel;

	protected function getParentModel(){
		if(!$this->parentModel){
			throw new \Exception('Please define parentModel property in the class:'.get_called_class());
		}
		return app($this->parentModel);
	}

	public function view($user, string $modelClass, $modelId = null)
	{
		$permission = "{$this->getParentModel()->getTable()}.view";
		return $user->hasPermission($permission);
	}

	public function create($user, string $modelClass){

		return $user->hasPermission(["{$this->getParentModel()->getTable()}.create", "{$this->getParentModel()->getTable()}.update"]);
	}

	public function update($user, \Eloquent $model){

		return $user->hasPermission(["{$this->getParentModel()->getTable()}.update"]);
	}

	public function delete($user, \Eloquent $model){

		return $user->hasPermission(["{$this->getParentModel()->getTable()}.update"]);
	}
}