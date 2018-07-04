<?php

namespace Czone\Core\Notifications\Controllers;

use Carbon\Carbon;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Notifications\Models\Notification;
use Illuminate\Routing\Controller;

class NotificationsController extends Controller
{
    use CrudControllerTrait;

    public static $_modelClass = Notification::class;

    protected function index()
    {
        $this->markAsRead();

        $modelClass = self::getModelClass();
        $results = $modelClass
            ::applyFilters(\Request::input('filters', []))
            ->where('notifiable_id', \Auth::user()->id)
            ->where('notifiable_type', \Auth::user()->getTable())
            ->orderBy(\Request::input('sortBy', 'created_at'), \Request::input('sortDir', 'DESC'))
            ->paginate();
        if(\Request::ajax() || \Request::wantsJson()){
            return $results;
        }else{
            $model =  app($modelClass);
            return response()->view('notifications::notifications.table', ['schema' => [], 'data' => $results]);
        }

    }

    protected function unread(){
        $modelClass = self::getModelClass();
        $results = $modelClass
            ::where('notifiable_id', \Auth::user()->id)
            ->where('notifiable_type', \Auth::user()->getTable())
            ->orderBy('created_at', 'DESC')
            ->paginate();
        if(\Request::ajax() || \Request::wantsJson()){
            return $results;
        }else{
            $model =  app($modelClass);
            return view('notifications::notifications.unread', ['schema' => [], 'data' => $results]);
        }
    }

    private function markAsRead(){
        Notification::where('read_at', null)
            ->where('notifiable_id', \Auth::id())
            ->update(['read_at' => Carbon::now()]);

    }
}