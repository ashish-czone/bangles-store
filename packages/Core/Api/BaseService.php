<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 3/7/17
 * Time: 6:49 PM
 */

namespace Czone\Core\Api;


class BaseService
{
    /**
     * @var BaseModel
     */
    public $model;



    public function save(array $modelData, array $relations = null){

        if($this->model->getKey()){
            $model = $this->model->findOrFail($this->model->getKey());
        }
        if($relations){
            $model->saveRelated($modelData, $relations);
        }else{
            $model->fill($modelData)->save();
        }

    }




    public function delete(int $projectId){
        $project = Project::findOrFail($projectId);
        $project->delete();
    }
}