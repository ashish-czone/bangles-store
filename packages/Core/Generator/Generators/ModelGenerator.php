<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 21/05/18
 * Time: 4:11 PM
 */

namespace Czone\Core\Generator\Generators;


use Czone\Core\Generator\Api\Schema;
use Czone\Core\Generator\Api\Table;

class ModelGenerator
{

    protected $path;

    protected $namespace;

    public function __construct($path, $namespace)
    {
        $this->path = $path;
        $this->namespace = $namespace;
    }

    public function create(Schema $schema){
        foreach ($schema->getTables() as $table){
            $output = $this->_create($table);
            $filename = date('Y_m_d_create_'.$table->getName().'_table.php');
            \File::put($this->path.DIRECTORY_SEPARATOR.$filename, $output);
        }
    }

    protected function processRules(Table $table){
        $rules = [];
        $unique = [];
        foreach ($table->getFields() as $field){
            if($field->isRequired()){
                $rules[$field->getName()] = 'required';
                if($field->getLength()){
                    $rules[$field->getName()] .= '|max:'.$field->getLength();
                }
            }

            if($field->isUnique()){
                $unique[] = $field->getName();
            }
        }
        return [$rules, $unique];
    }

    protected function getFullTextIndexColumns(Table $table){
        $columns = [];
        foreach ($table->getFields() as $field) {
            if ($field->isPartOfFullTextIndex()) {
                $columns[] = $field->getName();
            }
        }
        return $columns;
    }

    protected function getCasts(Table $table){
        $casts = [];
        foreach ($table->getFields() as $field) {
            if ($field->getCastsAs()) {
                $casts[$field->getName()] = $field->getCastsAs();
            }
        }
        return $casts;
    }

    protected function getAttributes(Table $table){
        $attributes = [];
        foreach ($table->getFields() as $field) {
            if ($field->getDefault()) {
                $attributes[$field->getName()] = $field->getDefault();
            }
        }
        return $attributes;
    }

    protected function getFillable(Table $table){
        $fillable = [];
        foreach ($table->getFields() as $field) {
            if ($field->isFillable()) {
                $fillable[] = $field->isFillable();
            }
        }
        return $fillable;
    }

    protected function getAdminFillable(Table $table){
        $fillable = [];
        foreach ($table->getFields() as $field) {
            if ($field->isAdminFillable()) {
                $fillable[] = $field->isAdminFillable();
            }
        }
        return $fillable;
    }

    public function _create(Table $table){
        list($rules, $unique) = $this->processRules($table);
        $output = '
        <?php

namespace '.$this->namespace.';

class '.$table->getModelName().' extends \Eloquent
{'
            ;

        $output .= '
            public $rules = '.json_encode($rules).';
        ';
        $output .= '
            public $unique = '.json_encode($unique).';
        ';

        $output .= '
            public static $fulltextColumns = '.json_encode($this->getFullTextIndexColumns($table)).';
        ';

        $output .= '
            public static $attributes = '.json_encode($this->getAttributes($table)).';
        ';

        $output .= '
            public static $fillable = '.json_encode($this->getFillable($table)).';
        ';

        $output .= '
            public static $adminFillable = '.json_encode($this->getAdminFillable($table)).';
        ';
        $output .= '
            public static $casts = '.json_encode($this->getCasts($table)).';
        ';

        $output .= '
        }  
        ';

        return $output;
    }
}