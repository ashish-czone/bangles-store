<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 16/01/18
 * Time: 4:22 PM
 */

namespace Czone\Core\Api\Traits;


use Illuminate\Support\Collection;

trait IsHierarchical
{

    public $isHierarchical = true;

    static $countRelation = 'products';

    //Fields required-> Model must have - parent_id, path, level
    public static function bootIsHierarchical(){
        static::deleted(function (\Eloquent $model){
            $model->children->each->delete();
        });
        static::created(function (\Eloquent $model){
            $parents = $model->getParents();
            $model->path = $parents? $parents->keys()->implode('/').'/'.$model->getKey(): $model->getKey();
            $model->level = $parents? $parents->count(): 0;
            $model->save();
        });

        static::updating(function (\Eloquent $model){
            if($model->isDirty('parent_id')){
                $oldPath = $model->path;
                $parents = $model->getParents();
                $newPath = $parents? $parents->keys()->implode('/').'/'.$model->getKey(): $model->getKey();
                $newLevel = $parents? $parents->count(): 0;
                $modelClass = get_class($model);
                $data = ['path' => \DB::raw("REPLACE(path, '$oldPath', '$newPath')")];
                if($newLevel > $model->level){
                    $data['level'] = \DB::raw('level + '.($newLevel - $model->level));
                }elseif($newLevel < $model->level){
                    $data['level'] = \DB::raw('level - '.($model->level - $newLevel));
                }
                $modelClass::where('parent_id', $model->getKey())->update($data);
                $model->path = $newPath;
                $model->level = $newLevel;
            }
        });
    }

    public function setParentIdAttribute($value){
        $this->attributes['parent_id'] = $value? $value: 0;
    }

    public function children(){
        return $this->hasMany(__CLASS__, 'parent_id', $this->getKeyName());
    }

    public function parent(){
        return $this->belongsTo(__CLASS__, 'parent_id', $this->getKeyName());
    }

    public function getParents($parents = null){
        if($this->parent){
            if(!$parents){$parents = collect([]);}
            $parents[$this->parent->getKey()] = $this->parent;
            return $this->parent->getParents($parents);
        }else{
            return $parents?$parents->reverse():collect();
        }
    }

    public function getRecursiveParents(){
        if($this->parent){
            $this->parent->getRecursiveParents();
        }
    }

    public static function getNodeList($separator = '--', $counts = true){
        $items = static::getChildrenFromCollection(null, $counts);
        $options = [];
        foreach ($items as $key => $item){
            $title = str_repeat($separator, $item->level). $item->title;
            $property = static::$countRelation."_count";
            $count = $item->$property;
            $title = $counts? "$title ($count)": "";
            $options[$item->getKey()] = $title;
        }
        return $options;
    }

    public static function friendlyTitle(Collection $collection, $separator = '--'){
        return $collection->transform(function ($item) use($separator){
            $item->title = str_repeat($separator, $item->level). $item->title;
            return $item;
        });
    }

    public static function getChildrenFromCollection($collection = null, $counts = false){
        if(!$collection){
            $collection = static::withCount(static::$countRelation)
                ->orderBy('title')
                ->where('parent_id', 0)
                ->get();
        }
        $children = collect([]);
        $collection->each(function ($item, $key) use($children, $counts){
            $children->merge($item->getChildren($children, $counts));
        });
        return $children;
    }

    public function getChildren($children = null, $counts = false){
        if(!$children){$children = collect([]);}
        if($counts){
            $property = static::$countRelation."_count";
            $this->$property = $this->{static::$countRelation}()->count();
        }
        $children[] = $this;
        if($this->children){
            $this->children->each->getChildren($children, $counts);
        }
        return $children;
    }

    public static function getRecursiveChildrenFromCollection($collection = null){
        if(!$collection){
            $collection = static::withCount(static::$countRelation)
                ->orderBy('title')
                ->where('parent_id', 0)
                ->get();
        }
        $collection->each->getRecursiveChildren();
        return $collection;
    }

    public function getRecursiveChildren(){
        if($this->children){
            $this->children->each->getRecursiveChildren();
        }
    }

}