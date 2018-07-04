<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 1/7/17
 * Time: 1:30 PM
 */

namespace Czone\Core\Api\Search;


class Filter
{

    const OPERATOR_NOT_EQUAL = '<>';
    const OPERATOR_EQUAL = '=';
    const OPERATOR_GREATER_THAN = '>';
    const OPERATOR_LESS_THAN = '<';
    const OPERATOR_LIKE = 'like';
    const OPERATOR_ILIKE = 'ilike';

    private $operators = [
        self::OPERATOR_EQUAL,
        self::OPERATOR_LIKE,
        self::OPERATOR_ILIKE
    ];

    private $field;

    private $value;

    private $conditionType;

    /**
     * @return string
     */
    public function getField()
    {
        return $this->field;
    }

    /**
     * @param string $field
     */
    public function setField($field)
    {
        $this->field = $field;
        return $this;
    }

    /**
     * @return string
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * @param mixed $value
     */
    public function setValue($value)
    {
        $this->value = $value;
        return $this;
    }

    /**
     * @return string
     */
    public function getConditionType():string
    {
        return $this->conditionType;
    }

    /**
     * @param string $conditionType
     * @return $this
     * @throws \InvalidArgumentException
     */
    public function setConditionType(string $conditionType)
    {
        if(!in_array($conditionType, $this->operators, true)){
            throw new \InvalidArgumentException("Condition type passed must be one of ".implode(",", $this->operators));
        }
        $this->conditionType = $conditionType;
        return $this;
    }


}