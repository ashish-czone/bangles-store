<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 22/11/17
 * Time: 12:01 PM
 */

namespace Czone\Core\Api\Traits;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

trait IsSearchable
{


    private function getColumnType($column, $type = null){
        $casts = $this->getCasts();
        if(!$type){
            $type = isset($casts[$column]) ? $casts[$column]: 'string';
        }

        switch ($type){
            case 'int':
            case 'integer':
                $method = 'integer';

                break;
            case 'real':
            case 'float':
            case 'double':
                $method = 'integer';
                break;
            case 'string':
                if (method_exists($this, 'get'.ucfirst($column).'Options')){
                    $method = 'enum';
                }else{
                    $method = 'string';
                }

                break;
            case 'bool':
            case 'boolean':
                $method = 'boolean';
                break;
            case 'object':
            case 'array':
            case 'json':
            case 'collection':
                $method = null;
                break;
            case 'date':
                $method = 'date';
                break;
            case 'datetime':
                $method = 'datetime';
                break;
            case 'timestamp':
                $method = 'datetime';
                break;
            default:
                if(strpos($type, '.') !== false){
                    list($method, ) = explode('.', $type);
                }else{
                    $method = null;
                }

        }
        return $method;
    }

    public function getFormSchema($fields = [], $formType = 'Add', $nested = false){
        if(!in_array($formType, ['Add', 'Search'])){
            throw new \Exception('Unsupported form schema type');
        }
        $properties =   [];
        $uiWidget =     [];
        $required = [];

        //$fields = array_intersect($fields, array_keys($this->getCasts()));

        foreach ($fields as $key => $column){
            if(is_array($column) && method_exists($this, $key)){
                /**
                 * @var  $relation Relation
                 */
                $relation = $this->$key();
                $relationForm = $relation->getRelated()->getFormSchema($column, $formType, true);
                $properties ['user'] = $relationForm;
                continue;
            }
            if(is_string($key)){
                $type = $column;
                $column = $key;
                $multiple = true;
            }else{
                $type = isset($this->getCasts()[$column])? $this->getCasts()[$column]: 'string';
                $multiple = false;
            }

            $method = $this->getColumnType($column, $type);
            if(!$method){
                continue;
            }
            $methodName = 'get'.ucfirst($method).$formType.'Field';

            if($method == 'reference'){
                if(strpos($type, '.') !== false){
                    list(, $tableName) = explode('.', $type);
                }else{
                    $tableName = str_plural(str_replace('_id', '', $column));
                }
                $morphMap = Relation::morphMap();
                $className = $morphMap[$tableName];
                list($prop, $uiWid) = $this->$methodName($column, $className, $multiple);
            }else if(array_key_exists($column, $this->foreignKeys)){
                $methodName = 'getReference'.$formType.'Field';
                list($prop, $uiWid) = $this->$methodName($column, $this->foreignKeys[$column]);
            }else{
                list($prop, $uiWid) = $this->$methodName($column);
            }

            $properties = array_merge($properties, $prop);
            $uiWidget = array_merge($uiWidget, $uiWid);

            if(isset($this->rules[$column])){
                if(is_array($this->rules[$column]) && in_array('required', $this->rules[$column])){
                    $required[] = $column;
                }else if(is_string($this->rules[$column]) && strpos($this->rules[$column], 'required') !== false){
                    $required[] = $column;
                }
            }

        }


        $formData = [
            "title" => "$formType ".studly_case(str_singular($this->getTable())),
            "className" => $formType == 'Search'? "form-inline": "",
            "description" => "",
            "required" => $formType == 'Search'? []: $required,
            "type" => "object",
            "primaryKey" => $this->getKeyName(),
            "uiSchema" => $uiWidget,
            "properties" => $properties
        ];

        return $formData;
    }

    protected function getReferenceAddField($column, $className, $multiple = false){
        return $this->getReferenceSearchField($column, $className, $multiple);
    }

    protected function getReferenceSearchField($column, $className, $multiple = false){

        /**
         * @var $model \Eloquent
         */
        $model = app($className);

        if(isset($model->isHierarchical)){
            $records = $className::getChildrenFromCollection();
            $enum = $records->pluck($model->getKeyName());
            $enumNames = $records->pluck($model->displayField);
            foreach ($records as $key => $value){
                $enumNames[$key] = str_repeat('--', $value->level).$value->{$model->displayField};
            }
        }else{
            $records = $model->all();
            $enum = $records->pluck($model->getKeyName());
            $enumNames = $records->pluck($model->displayField);
        }

        $properties = [];
        if($multiple){
            $properties[$column]['type'] = 'array';
            $properties[$column]['uniqueItems'] = true;
            $properties[$column]['maxItems'] = 1;
            $uiWidgetType = 'checkboxes';
            $properties[$column]['items'] = ['type' => 'number'];
            $properties[$column]['items']['enum'] = $enum;
            $properties[$column]['items']['enumNames'] = $enumNames;
        }else{
            $properties[$column]['type'] = 'number';
            $uiWidgetType = 'select';
            $properties[$column]['enum'] = $enum;
            $properties[$column]['enumNames'] = $enumNames;
        }



        $uiWidget = [];
        $uiWidget[$column] = [
            "ui:widget" => $uiWidgetType
        ];
        return [$properties, $uiWidget];
    }

    protected function getIntegerAddField($column){
        $properties = []; $uiWidget = [];
        $properties[$column]['type'] = 'number';
        $properties[$column]['title'] = $column;
        $uiWidget[$column] = [
            "ui:widget" => 'text'
        ];
        return [$properties, $uiWidget];
    }

    protected function getIntegerSearchField($column){
        return $this->getRangeSearchFields($column, 'number', 'text', 'Min', 'Max');
    }

    protected function getBooleanAddField($column){
        return $this->getBooleanSearchField($column);
    }

    protected function getBooleanSearchField($column){
        $methodName = 'get'.ucfirst($column).'Options';
        $options = [];
        if(method_exists($this,$methodName))
        {
            $options = $this->$methodName();
        }

        $type = isset($this->getCasts()[$column])? $this->getCasts()[$column]: 'string';
        $properties = []; $uiWidget = [];
        $properties[$column]['type'] = $type;
        $properties[$column]['title'] = $column;
        //$properties[$column]['enum'] = array_keys($options);
        //$properties[$column]['enumNames'] = array_values($options);
        if(empty($options))
        {
            $uiWidget[$column] = [
                "ui:widget" => 'text'
            ];
        }

        return [$properties, $uiWidget];
    }

    protected function getStringAddField($column){
        $uiWidgetType = 'text';
        if(method_exists($this, 'getMediaColumns')){
            $columns = array_keys($this->getMediaColumns());
            if(in_array($column, $columns)){
                $uiWidgetType = 'file';
            }
        }
        return $this->getStringSearchField($column, $uiWidgetType);
    }

    protected function getStringSearchField($column, $uiWidgetType = 'text'){
        $properties = []; $uiWidget = [];
        $properties[$column]['type'] = 'string';
        $properties[$column]['title'] = $column;
        $uiWidget[$column] = [
            "ui:widget" => $uiWidgetType
        ];
        return [$properties, $uiWidget];
    }

    protected function getDateAddField($column){
        $properties = []; $uiWidget = [];
        $properties[$column]['type'] = 'string';
        $properties[$column]['title'] = $column;
        $uiWidget[$column] = [
            "ui:widget" => 'alt-date'
        ];
        return [$properties, $uiWidget];
    }

    protected function getDateSearchField($column){

        return $this->getRangeSearchFields($column, 'string', 'alt-date');
    }

    protected function getDateTimeAddField($column){
        $properties = []; $uiWidget = [];
        $properties[$column]['type'] = 'string';
        $properties[$column]['title'] = $column;
        $uiWidget[$column] = [
            "ui:widget" => 'date-time'
        ];
        return [$properties, $uiWidget];
    }

    protected function getDateTimeSearchField($column){
        return $this->getRangeSearchFields($column, 'string', 'date-time');
    }

    protected function getRangeSearchFields($column, $formDataType, $uiWidgetType, $from_title = 'from', $to_title = 'to'){
        $properties = []; $uiWidget = [];

        $properties[$column.".min"] = [
            "type" => $formDataType,
            "title" => "$from_title ".$column,
        ];
        $uiWidget[$column.".min"] = [
            "ui:widget" => $uiWidgetType
        ];
        $properties[$column.".max"] = [
            "type" => $formDataType,
            "title" => "$to_title ".$column,
        ];
        $uiWidget[$column.".max"] = [
            "ui:widget" => $uiWidgetType
        ];
        return [$properties, $uiWidget];
    }

    protected function getEnumAddField($column){
        return $this->getEnumSearchField($column);
    }

    protected function getEnumSearchField($column){
        $methodName = 'get'.ucfirst($column).'Options';
        $options = $this->$methodName();
        $properties = []; $uiWidget = [];
        $properties[$column]['type'] = 'string';
        $properties[$column]['title'] = $column;
        $properties[$column]['enum'] = array_keys($options);
        $properties[$column]['enumNames'] = array_values($options);
        $uiWidget[$column] = [
            "ui:widget" => 'select'
        ];
        return [$properties, $uiWidget];
    }

    public function scopeApplyFilters(Builder $builder, array $filters = []){
        $filters = array_except($filters, ['token', 'XDEBUG_SESSION_START']);

        $model = $this;
        $builder->where(function ($query) use($filters, $model){
            foreach ($filters as $key => $filter) {
                if(is_array($filter) && method_exists($model, $key)){
                    $query->whereHas($key, function (Builder $query) use ($filter, $model, $key){
                        /**
                         * @var $relation Relation
                         */
                        $relation = $model->$key();
                        $relation->getRelated()->scopeApplyFilters($query, $filter);
                    });
                }else{
                    $model->addFilterToField($query, $key, $filter);
                }

            }
        });

        return $builder;
    }

    private function addFilterToField(Builder $query, string $field, $value){
        if(!is_array($value) && trim($value) === ""){
            return $query;
        }
        $column = str_replace('.max', '', str_replace('.min', '', $field));
        if(strpos($column, '.') !== false){
            list(, $column) = explode('.', $column);
        }

        $type = $this->getColumnType($column);
        $field = strpos($field, '.')? $field: $this->getTable().".".$field;
        if(is_array($value) && array_intersect(['min', 'max'], array_keys($value))){
            if(isset($value['min'])){
                $query->where($field, '>=', trim($value['min']));
            }
            if(isset($value['max'])){
                $query->where($field, '<=', trim($value['max']));
            }
        }else if(strpos($field, '.min') !== false || strpos($field, '.max') !== false){
            if(strpos($field, '.min') !== false){
                $query->where(str_replace('.min', '', $field), '>=', trim($value));
            }
            if(strpos($field, '.max') !== false){
                $query->where(str_replace('.max', '', $field), '<=', trim($value));
            }
        }elseif($type == 'enum' || $type == 'reference' || $type == 'boolean' || $type == 'integer' || $type == 'date' || $type == 'datetime'){
		    $query->whereIn($field, is_array($value)?$value: [$value]);
	    }elseif(is_string($value)){
            $query->where($field, 'LIKE', "%{$value}%");
        }
        
        return $query;
    }
}