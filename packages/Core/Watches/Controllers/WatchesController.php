<?php

 namespace Czone\Core\Watches\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\Api\Traits\HasCreatedBy;
use Czone\Core\Watches\Models\Watch;
use Czone\Listings\Models\Listing;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Validation\UnauthorizedException;

class WatchesController extends Controller
{

    use CrudControllerTrait;

    protected function index()
    {

        $results = Listing::whereHas('watches', function ($query){
                $query->where('userable_id', \Auth::id());
	            $query->where('userable_type', \Auth::user()->getTable());
            })
            ->with(['watches' => function ($query){
	            $query->where('userable_id', \Auth::id());
	            $query->where('userable_type', \Auth::user()->getTable());
            }])
            ->withCount('activeBids as bids_count')
            ->orderBy(\Request::input('order_by', 'created_at'), \Request::input('order_direction', 'DESC'))
            ;

        return response()->json($results->paginate());
    }

    public function deleteMultiple(Request $request)
    {
        $watches = $request->input('watches');
        $model = app(Watch::class);
        $result = $model->whereIn('watch_id', $watches)->delete();

        return response()->json($result);
    }

    public function userIndex(){
        $watches = Watch::with('watchable')
            ->where('userable_id', \Auth::id())
	        ->where('userable_type', \Auth::user()->getTable())
            ->orderByDesc('created_at')
            ->paginate();
        if(\Request::ajax() || \Request::wantsJson()){
            return $watches;
        }else{
            return view('watches::watches.index', ['watches' => $watches]);
        }
    }

    public function userDelete($watchable_type, $watchable_id)
    {
        if(!isset(Relation::$morphMap[$watchable_type])){
            throw new \RuntimeException('Invalid Watchable Type \''.$watchable_type.'\', Must be present in morphMap');
        }
        $watchableClass = Relation::$morphMap[$watchable_type];
        $watchable = $watchableClass::findOrFail($watchable_id);
        $watch = $watchable->watches()
	                ->where('userable_id', \Auth::id())
	                ->where('userable_type', \Auth::user()->getTable())
	                ->delete();

        if(\Request::ajax() || \Request::wantsJson()){
            return $watch;
        }else{
            return redirect()->back()->with('success', __('You are no longer watching \''.$watchable->{$watchable->displayField}.'\''));
        }
    }

    public function userSave($watchable_type, $watchable_id){
        if(!isset(Relation::$morphMap[$watchable_type])){
            throw new \RuntimeException('Invalid Watchable Type \''.$watchable_type.'\', Must be present in morphMap');
        }
        $watchableClass = Relation::$morphMap[$watchable_type];
        $watchable = $watchableClass::findOrFail($watchable_id);
        $exists = $watchable->watches()->where('userable_id', \Auth::id())
                            ->where('userable_type', \Auth::user()->getTable())
	                        ->first();
        if($exists){
            throw new CustomLogicException('Already watching \''.$watchable->{$watchable->displayField}.'\'');
        }

        $watch = app(Watch::class);
        $watch->userable_id = \Auth::id();
	    $watch->userable_type = \Auth::user()->getTable();
        $watch = $watchable->watches()->save($watch);
        if(\Request::ajax() || \Request::wantsJson()){
            return $watch;
        }else{
            return redirect()->back()->with('success', __('You are now watching \''.$watchable->{$watchable->displayField}.'\''));
        }

    }
}