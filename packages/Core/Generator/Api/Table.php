<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 21/05/18
 * Time: 2:26 PM
 */

namespace Czone\Core\Generator\Api;


use Illuminate\Support\Str;

class Table
{

    protected $name;

    protected $displayField;

    /**
     * @var Field[]
     */
    protected $fields;

    public function __construct($name, $displayField = 'title')
    {
        $this->name = $name;
        $this->displayField = $displayField;
    }

    public function addField($name, $type){
        $this->fields[] = new Field($name, $type);
        return $this;
    }

    public function getFields(){
        return $this->fields;
    }

    public function getName(){
        return $this->name;
    }

    public function getCamelCased(){
        return Str::studly($this->name);
    }

    public function getSingular(){
        return str_singular($this->name);
    }

    public function getModelName(){
        return Str::studly(str_singular($this->name));
    }

    public function getDisplayField(){
        return $this->displayField;
    }

}