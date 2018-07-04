<?php

namespace Czone\Core\Api;

use Carbon\Carbon;
use Czone\Core\Addresses\Traits\HasGeoAddresses;
use Czone\Core\Api\Search\Criteria;
use Czone\Core\Api\Traits\HasAbstractRelationships;
use Czone\Core\Api\Traits\HasCreatedBy;
use Czone\Core\Api\Traits\IsSearchable;
use Czone\Core\Api\Traits\ModifiesLaravelModel;
use Czone\Core\Api\Traits\TimeZoneConversion;
use Czone\Core\Api\Traits\UsesFullTextSearch;
use Czone\Core\Users\Models\User;
use Doctrine\DBAL\Schema\SchemaException;
use Doctrine\DBAL\Types\Type;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use DB;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;


class BaseModel extends \Illuminate\Database\Eloquent\Model
{

    use HasAbstractRelationships, IsSearchable, TimeZoneConversion, ModifiesLaravelModel, UsesFullTextSearch;

    static $TRANSACTION_IN_PROGRESS = 0;

    static $pending_events = [];

    static $traitMethods = [];

    protected $saveRelations = [];

    protected $deleteRelations = [];

    protected $rules = [];

    public $displayField = 'title';

    public static $snakeAttributes = false;

	public static $inheritsPermissionsFrom = null;


    const EVENT_EXPIRED = 'expired';

    const CREATED_BY_COLUMN = 'user_id';


    const DISTANCE_UNIT_MILES = 'miles';
    const DISTANCE_UNIT_KM = 'km';


    const MEDIA_TYPE_IMAGE = 'image';
    const MEDIA_TYPE_VIDEO = 'video';
	const MEDIA_TYPE_AUDIO = 'audio';
    const MEDIA_TYPE_DOCUMENT = 'document';

	const STATUS_PUBLISHED    =   'published';
	const STATUS_DRAFT        =   'draft';

    protected $foreignKeys = [];

	const SMALL_IMAGE   =   'SMALL_IMAGE';

	protected $thumbnailConfigs = [
		self::SMALL_IMAGE => [
			'width' => 150,
			'height' => 150
		]
	];

    protected $unique = [];

    protected $defaultCasts = [];

    public static $fulltextColumns = [];

    public function __construct(array $attributes = [])
    {

        if(method_exists($this, 'getAdditionalRules')){
            $this->rules = array_merge_recursive($this->rules, $this->getAdditionalRules());
        }
        $this->casts = array_merge($this->defaultCasts, $this->casts);
        parent::__construct($attributes);

        foreach (static::$traitMethods as $traitMethod){
            if(method_exists($this, $traitMethod)){
                $this->$traitMethod();
            }

        }
    }

    public function fill(array $attributes)
    {
        if(Utils::getArea() === 'admin'){
            //We have opened up mass assignment for the entire admin section. However, in cases where more granularity is needed, we may use role based authorization
            //to determine whether a user can modify a certain field or not
	        if(property_exists($this, 'adminFillable')){
		        $this->fillable($this->adminFillable);
	        }

            $this->guard([$this->getKeyName(), 'token', 'XDEBUG_SESSION_START']);
        }
        return parent::fill($attributes);
    }


    public function getCreatedAtAttribute($value){
        return $this->toUserTimezone($value);
    }

    public function getUpdatedAtAttribute($value){
        return $this->toUserTimezone($value);
    }

    public function canEditResource(User $user){
        if(method_exists($this, 'isOwner')){
            return $this->isOwner($user);
        }
        return true;
    }

    public function canDeleteResource(User $user){
        if(method_exists($this, 'isOwner')){
            return $this->isOwner($user);
        }
        return true;
    }

    public function canViewResource(User $user){

        return true;
    }

    public function isOwner(User $user){
        $user = $this->owner($user)->first();
        return !is_null($user);
    }

    public function scopeOwner(Builder $builder, User $user){
        $column = static::CREATED_BY_COLUMN;
        return $builder->where($this->getTable().'.'.$column, '=', $user->getKey())
            ->where($this->getTable().'.'.$this->getKeyName(), $this->getKey());

    }

    public function getRules($data = []){
        $rules = $this->rules;
	    $key = $this->getKey() ? $this->getKey() : (isset($data[$this->getKeyName()])? $data[$this->getKeyName()]: null);
        if($key){
            foreach ($rules as $field => $rule){
                if(is_string($rule)){
                    $rules[$field] = 'sometimes|'.$rule;
                }else{
                    $rules[$field] = array_prepend($rule, 'sometimes');
                }

            }
        }
        foreach ($this->unique as $unique) {

				        if (!isset($rules[$unique])) {
					        $rules[$unique][] =  $key ? Rule::unique($this->getTable())->ignore($key) : Rule::unique($this->getTable());
				        } else if (is_string($rules[$unique])) {
					        $rules[$unique] = $key ? $rules[$unique].'|unique:'.$this->getTable().','.$unique.','.$key.','.$this->getKeyName() : $rules[$unique].'|unique:'.$this->getTable().','.$unique;
				        }

        }



        return $rules;
    }

    public function getValidationRules($saveRelations = null, $data = null){
		$data = $data ?: \Request::all();
        $rules = $this->getRules();
        if(!$saveRelations){
            $saveRelations = $this->saveRelations;
        }
        foreach ($saveRelations as $saveRelation){
            /**
             * @var $relation Relation
             */
            $relation = $this->$saveRelation();
            if($relation instanceof BelongsTo || $relation instanceof MorphTo || $relation instanceof HasOne || $relation instanceof MorphOne){
                $rules[$saveRelation] = $relation->getRelated()->getRules($data[$saveRelation]);
            }else if($relation instanceof HasMany || $relation instanceof MorphMany){
            	if(isset($data[$saveRelation])){
		            foreach ($data[$saveRelation] as $dta){
			            $rules[$saveRelation][] = $relation->getRelated()->getRules($dta);
		            }
	            }


            }else if($relation instanceof BelongsToMany || $relation instanceof MorphToMany){
                //$rules[$saveRelation.'.*'] = $relation->getRelated()->getRules();
            }

        }

        return Arr::dot($rules);
    }


    /**
     * @param Criteria $criteria
     * @return \Eloquent
     */
    public function getList(Criteria $criteria = null): \Eloquent{
        $query = self::select('*');

        if($criteria){
            $filters = $criteria->getFilters();
            foreach ($filters as $filter){
                $query::where($filter->getField(), $filter->getValue(), $filter->getConditionType());
            }
            $sortOrders = $criteria->getSortOrders();
            foreach ($sortOrders as $sortOrder){
                $query::orderBy($sortOrder->getField(), $sortOrder->getDirection());
            }
        }


        return $query;
    }

    public function saveRelated(array $modelData = [], array $relations = null){
        $relations = $relations? $relations: $this->saveRelations;
        $relations = is_string($relations)? [$relations]:$relations;
        //DB::beginTransaction(); //Start transaction!
        self::$TRANSACTION_IN_PROGRESS = 1;

            /*if(isset($modelData[$this->primaryKey])){
                $modelObj = self::findOrFail($modelData[$this->primaryKey]);
            }else{
                $modelObj = $this->newInstance();
            }*/
            $modelObj = $this;

            $except = [];
            foreach ($relations as $relation){
                $rels = explode('.', $relation);
                $except[] = $rels[0];
            }

            $modelObj->fill(array_except($modelData, $except))->save();
            $idValue = $modelObj->getAttribute($this->primaryKey);

            //saving logic here
            foreach ($relations as $relation){
                if(strpos($relation, '.') !== false){
                    $relationParts = explode('.', $relation);
                    list($relation, $subrelation) = $relationParts;
                    array_shift($relationParts);
                }else{
                	$subrelation = null;
	                $relationParts = [];
                }


                //if(!empty($modelData[$relation])){
                // above check should not be there, if i want to remove all children of a parent then i send blank array, and in this case condition gets failed.
                    $relationType = $modelObj->$relation();
                    if($relationType instanceof HasMany || $relationType instanceof MorphMany){
                        $parentKeyName = $relationType->getRelated()->getKeyName();
	                    /*$currentQuery = $relationType->getRelated()
	                                                 ::where($relationType->getForeignKeyName(), '=', $idValue);
	                    if($relationType instanceof MorphMany){
	                    	$currentQuery->where($relationType->getMorphType(), '=', $modelObj->getTable());
	                    }
                        $current = $currentQuery->pluck(
                                $parentKeyName
                            )->all();*/

	                    $new = [];


                        if(isset($modelData[$relation])){
                            foreach ($modelData[$relation] as $tmpkey => $relationData){

                                if($relationData instanceof \Eloquent){
                                    $newObject = $relationData;
                                    $relationType->save($newObject);
	                                $new[] = $newObject->getKey();
                                    if(isset($subrelation) && isset($relationData->$subrelation)){
                                        $newObject->saveRelated($relationData, [$subrelation]);
                                    }
                                }else{
                                    if(isset($relationData[$parentKeyName])){
                                        $newObject = $relationType->getRelated()->findOrFail($relationData[$parentKeyName]);

                                    }else{
                                        $newObject = $relationType->getRelated()->newInstance();
                                    }
                                    //dd($modelData[$relation], $relation, $subrelation);
                                    $newObject->fill(isset($subrelation)? array_except($relationData, $subrelation):$relationData);
                                    $relationType->save($newObject);
	                                $new[] = $newObject->getKey();
                                    if(isset($subrelation)){
                                        $newObject->saveRelated($relationData, [implode('.', $relationParts)]);
                                    }
                                }

                            }
                        }

	                    $current = $this->$relation->pluck($parentKeyName)->toArray();

	                    $toBeDeleted = array_diff($current, $new);
                        $relationType->getRelated()->destroy($toBeDeleted);

                    }else if($relationType instanceof BelongsToMany){
                        /**
                         * @var $relationType BelongsToMany
                         */
                        $pivotArray = [];
                        foreach ($modelData[$relation] as $relationData){
                            $pivotArray[] = isset($relationData['pivot'])? $relationData['pivot']: $relationData;
                        }
                        $relationType->sync($pivotArray);

                    }else if($relationType instanceof HasOne || $relationType instanceof MorphOne || $relationType instanceof BelongsTo || $relationType instanceof MorphTo){

                        $parentKeyName = $relationType->getRelated()->getKeyName();
                        /*$current = $relationType->getRelated()
                            ::where($relationType->getForeignKeyName(), '=', $idValue)
                            ->pluck(
                                $parentKeyName
                            )->all();*/
                        $new = [];



                        if(isset($modelData[$relation][$parentKeyName])){
                            $newObject = $relationType->getRelated()->findOrFail($modelData[$relation][$parentKeyName]);
                                $new[] =$modelData[$relation][$parentKeyName];
                        }else if($modelObj->{$relation} && $modelObj->{$relation}->{$parentKeyName}){
                            $newObject = $modelObj->{$relation};
                        }else{
                            $newObject = $relationType->getRelated()->newInstance();
                        }
                        if(!isset($modelData[$relation])){
	                        $relationType->delete();
                        }else{
	                        $newObject->fill($modelData[$relation]);
	                        $relationType->save($newObject);
                        }


                        if(isset($subrelation) && isset($modelData[$relation][$subrelation])){
                            $newObject->saveRelated($modelData[$relation], [$subrelation]);
                        }

                        /*$toBeDeleted = array_diff($current, $new);
                        $relationType->getRelated()->destroy($toBeDeleted);*/
                    }

                }
            //}



        //DB::commit();
        self::$TRANSACTION_IN_PROGRESS = 0;
        $this->firePendingEvents();
        return $modelObj;
    }
    

    private function firePendingEvents(){
        foreach (self::$pending_events as $pending_event){
            /**
             * @var $model \Eloquent
             */
            list($closure, $model) = $pending_event;
            $model->safeHandler($closure);
        }
        self::$pending_events = [];
    }



    public function safeHandler(\Closure $closure){
        if(self::$TRANSACTION_IN_PROGRESS){
            self::$pending_events[] = [$closure, $this];
        }else{
            $closure($this);
        }
    }

    public function getPermissions():array {
        $permissions = [];
        foreach ($this->permissions as $permission){
            $permissions[] = $this->getTable().".".$permission;
        }
        return $permissions;
    }


    public function scopeComplexPaginate(Builder $query){
        $perPage = $this->getPerPage();
        $curPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();

        $itemQuery = clone $query;

        $items = $itemQuery->forPage($curPage, $perPage)->get();

        $totalResult = $query->addSelect(DB::raw('count(*) as count'))->get();
        $totalItems = $totalResult->first()->count;
        return new \Illuminate\Pagination\LengthAwarePaginator($items->all(), $totalItems, $perPage);
    }

    public function scopePaginateSelect(Builder $builder, $columns = [], $flattenResult = true){
        $results = $builder->paginate();
            $results->setCollection($results->map(function ($result) use($columns, $flattenResult){
                if($flattenResult) {
                    $result = array_dot($result->toArray());
                }
                return array_only($result instanceof Collection?$result->toArray(): $result, $columns);
            }));


        return $results;
    }

    public function scopePublished(Builder $builder){
        return $builder->where('status', static::STATUS_PUBLISHED);
    }

}