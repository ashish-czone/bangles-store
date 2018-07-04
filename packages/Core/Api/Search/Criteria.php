<?php

namespace Czone\Core\Api\Search;
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 1/7/17
 * Time: 12:41 PM
 */
class Criteria
{



    /**
     * @var array
     */
    private $data = [];

    public function __construct()
    {
        $this->data['filters'] = [];
    }

    /**
     * @param string $field
     * @param mixed $value
     * @param string $conditionType
     * @return $this
     * @throws \InvalidArgumentException
     */
    public function addFilter(string $field, mixed $value, string $conditionType = 'eq')
    {

        $filter = new Filter();
        $filter->setField($field)
            ->setValue($value)
            ->setConditionType($conditionType);

        $this->data['filters'][] = $filter;
        return $this;
    }

    /**
     * @return Filter[]
     */
    public function getFilters():array {
        return $this->data['filters'];
    }


    public function addSortOrder(string $field, string $direction)
    {
        if (!isset($this->data['sort_orders'])) {
            $this->data['sort_orders'] = [];
        }
        $sortOrder = new SortOrder();
        $sortOrder->setField($field)
            ->setDirection($direction);
        $this->data['sort_orders'][] = $sortOrder;
        return $this;
    }

    /**
     * @return SortOrder[]
     */
    public function getSortOrders(): array {
        return $this->data['sort_orders'];
    }
}