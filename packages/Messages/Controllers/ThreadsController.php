<?php

namespace Czone\Messages\Controllers;


use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Listings\Models\Generated\Listing;
use Czone\Messages\Models\Generated\Participant;
use Czone\Messages\Models\Thread;
use Illuminate\Auth\Access\AuthorizationException;

class ThreadsController extends Controller
{
    use CrudControllerTrait;

    public static $_modelClass = Thread::class;

    public function userIndex(){

        //$filters = \Request::input('filters', []);

        $query = \Auth::user()
            ->threadsWithLatestMessageForInbox()
            ->orderBy(\Request::input('order_by', 'threads.updated_at'), \Request::input('order_direction', 'DESC'))
            ->with(['threadable.listing', 'participants' => function($query){
                $query->where('participants.user_id', \Auth::id());
            }, 'lastMessage' => function($query){
                $query
                    ->select('*')
                    ->addSelect('created_at as last_created_at')
                    ->with(['user' => function($query){
                        $query->withCount('completedBids', 'ratings');
                    }])
                    ->where('messages.user_id', '<>', \Auth::id())
                ;
            }])
            ;
        //echo $query->toSql();
	    //print_r($query->getBindings());
        return response()->json($query->paginate());
    }

    public function userView(Thread $thread){
        if(!$thread->isOwner(\Auth::user())){
            throw new AuthorizationException('You do not have access to this thread');
        }

        //Update thread read date
        $participant = Participant::where('user_id', \Auth::id())
            ->where('thread_id', $thread->getKey())
            ->first()
            ;
        if(!$participant)
        {
            throw new AuthorizationException('You do not have access to this thread');
        }
        $participant->setAttrLastRead(Carbon::now());
        $participant->save();


        $query = Thread::with([
            'messages' => function($query){
                $query->select('*')
                    ->addSelect('created_at as last_created_at')
                    ->with('user')
                    ;
            },

            'participants' => function($query){
                            $query->where('participants.user_id', '<>', \Auth::id());
                            $query->with([
                                'user' => function ($query) {
                                    $query->withCount('ratingCounts');
                                    $query->withCount('completedBids');
                                }
                            ]);
                        },

            'threadable.listing' => function($query) use ($thread){

                if($thread->threadable->listing->listing_type==\App\Models\Listing::TYPE_FOR_SHIP && $thread->threadable->listing->paid) {
                    $query->with([
                        'bids' => function ($query) use ($thread) {
                            $participants = $thread->participants->pluck('user_id');
                            $query->whereIn('bids.user_id', $participants);
                            $query->with(['user' => function ($query) {
                                $query->with('userable');
                                $query->with('ratingPercents');
                                $query->withCount('completedBids');
                            }]);
                        },
                        'user' => function ($query) {
                            $query->withCount('ratingCounts');
                        }
                    ]);
                }elseif ($thread->threadable->listing->listing_type==\App\Models\Listing::TYPE_FOR_SALE){
                    $query->with([
                        'user' => function ($query) {
                            $query->withCount('ratingCounts');
                        }
                    ]);
                }

                $query->with('media');
            }

            ])

            ->where('threads.thread_id', $thread->getKey())
        ;

        return response()->json($query->first());
    }
}
