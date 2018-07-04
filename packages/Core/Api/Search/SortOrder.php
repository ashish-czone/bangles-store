<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 1/7/17
 * Time: 2:03 PM
 */

namespace Czone\Core\Api\Search;


class SortOrder
{
    private $field;
    private $direction;

    const SORT_ASC = 'ASC';
    const SORT_DESC = 'DESC';

    /**
     * @return mixed
     */
    public function getField()
    {
        return $this->field;
    }

    /**
     * @param string $field
     */
    public function setField(string $field)
    {
        $this->field = $field;
        return $this;
    }


    /**
     * @return mixed
     */
    public function getDirection()
    {
        return $this->direction;
    }

    /**
     * @param string $direction
     * @return $this
     * @throws \InvalidArgumentException
     */
    public function setDirection(string $direction)
    {
        if(!in_array($direction, [SortOrder::SORT_ASC, SortOrder::SORT_DESC], true)){
            throw new \InvalidArgumentException("Direction must be either ASC or DESC");
        }
        $this->direction = $direction;
        return $this;
    }

}