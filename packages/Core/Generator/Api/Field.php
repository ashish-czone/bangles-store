<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 21/05/18
 * Time: 2:26 PM
 */

namespace Czone\Core\Generator\Api;


class Field
{

    protected $name;


    protected $type;

    protected $isRequired;

    protected $castsAs;

    protected $default;

    protected $isUnique;

    protected $isFillable;

    protected $isAdminFillable;

    protected $isPartOfFullTextIndex;

    protected $length;

    public function __construct($name, $type, $length = null, $isRequired = true, $castsAs = null, $default = null, $isUnique = false, $isFillable = false, $isAdminFillable = false, $isPartOfFullTextIndex = false)
    {
        $this->name = $name;
        $this->type = $type;
        $this->length = $length;
        $this->isRequired = $isRequired;
        $this->default = $default;
        $this->isUnique = $isUnique;
        $this->isFillable = $isFillable;
        $this->isAdminFillable = $isAdminFillable;
        $this->isPartOfFullTextIndex = $isPartOfFullTextIndex;
    }

    public function getType(){
        return $this->type;
    }

    public function getName(){
        return $this->name;
    }

    public function isRequired(){
        return $this->isRequired;
    }

    public function getCastsAs(){
        return $this->castsAs?$this->castsAs:Type::getCast($this->type);
    }

    public function getDefault(){
        return $this->default;
    }

    public function isUnique(){
        return $this->isUnique;
    }

    public function isFillable(){
        return $this->isFillable;
    }

    public function isAdminFillable(){
        return $this->isAdminFillable;
    }

    public function isPartOfFullTextIndex(){
        return $this->isPartOfFullTextIndex;
    }

    public function getLength(){
        return $this->length?$this->length:Type::getLength($this->type);
    }

}