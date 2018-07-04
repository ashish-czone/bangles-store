<?php

namespace Czone\Messages\Controllers;


use App\Http\Controllers\Controller;
use App\Models\Bid;
use App\Models\Listing;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Users\Models\User;
use Czone\Messages\Models\Message;
use Czone\Messages\Models\Participant;
use Czone\Messages\Models\Thread;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

class MessagesController extends Controller
{
    use CrudControllerTrait;

    public static $_modelClass = Message::class;

    public function userSave()
    {
    	$request = app(Request::class);
        $message = app(Message::class);
        $rules = $message->getValidationRules();
        $this->validate(app(Request::class), $rules);

	    if(!$request->input('threadable_id') || !$request->input('threadable_type'))
	    {
	    	throw new \InvalidArgumentException('Invalid data format');
	    }


       if($request->input('threadable_type')=='bids')
       {
	       \Request::merge(['is_private' => 1]);
	       $bid = Bid::where('bid_id', \Request::input('threadable_id'))->firstOrFail();
	       $threads = $bid->threads;

	       if($threads->isEmpty())
	       {
	       	    $threads[] = $this->createThread((int) $bid->bid_id, $bid->getTable(), \Auth::id(), \Auth::user()->userable_type=='companies'?$bid->listing->user_id:$bid->user_id);
	       }

	       $message = $this->saveMessage($threads[0]);

       }else{

	        $user = \Auth::user();

	        $listing = Listing::findOrFail(\Request::input('threadable_id'));

	        if($listing->listing_type == Listing::TYPE_FOR_SALE)
	        {
	            \Request::merge(['is_private' => 1]);
	        }

	        if($user->userable_type == 'customers') {
	            $message = $this->customerSave($listing);
	        }elseif($user->userable_type == 'companies') {
	            $message = $this->companySave($listing);
	        }
       }

        return response()->json($message);
    }

    protected function customerSave($listing){
        if($listing->listing_type == Listing::TYPE_FOR_SHIP){
            if(!\Request::input('threadable_id') || !\Request::input('user_id')){
                throw new \Exception('Both listing_id and user_id must be passed');
            }

            $thread = $listing->getUserThread(\Request::input('user_id'))->first();
            if(!$thread){
                $thread = $this->createThread($listing->getKey(), \Request::input('threadable_type'), \Auth::id(),\Request::input('user_id'));
            }

            return $this->saveMessage($thread);
        }else{
            if($listing->user_id == \Auth::id() && !\Request::input('user_id')){
                throw new \Exception('Listing owner must provide user_id of user to communicate with');

            }
            $contact_person = User::findOrFail(\Request::input('user_id'));

            if($contact_person->userable_type=='companies')
            {
                throw new \Exception('Your are not authorized to contact');
            }
            if($listing->user_id == \Auth::id()){
                $otherUserId = \Request::input('user_id');
                $thread = $listing->getUserThread($otherUserId)->first();
            }else{
                $otherUserId = $listing->user_id;
                $thread = $listing->getUserThread(\Auth::id())->first();

            }
            if(!$thread){
                $thread = $this->createThread($listing->getKey(), \Request::input('threadable_type'), \Auth::id(),$otherUserId);
            }

            return $this->saveMessage($thread);
        }

    }

    protected function companySave($listing){
        if(!\Request::input('threadable_id')){
            throw new \Exception('listing_id must be passed');
        }

        if($listing->listing_type==\App\Models\Listing::TYPE_FOR_SALE)
        {
            throw new \Exception('Your are not authorized to contact');
        }

        $thread = $listing->getUserThread(\Auth::id())->first();
        if(!$thread){
            $thread = $this->createThread($listing->getKey(), \Request::input('threadable_type'), \Auth::id(), $listing->user_id);
        }

        return $this->saveMessage($thread);
    }

    protected function saveMessage($thread){
        //Save Message
        $message = app(Message::class);
        $message->is_private = \Request::input('is_private', 0);
        $message->fill(\Request::all());
        $message->setAttrUserId(\Auth::id());
        $message->setAttrThreadId($thread->getKey());
        $message->save();
        return $message;
    }

	/**
	 * @param string $threadable_id
	 * @param int $threadable_type
	 * @param int $userId1
	 * @param int $userId2
	 *
	 * @return \Illuminate\Foundation\Application|mixed
	 */


    protected function createThread(int $threadable_id, string $threadable_type, int $userId1, int $userId2){
        $newThread = app(Thread::class);

	    $newThread->threadable_type = $threadable_type;
	    $newThread->threadable_id = $threadable_id;

        $newThread->save();

        //Add participants

        $participant = app(Participant::class);
        $participant->setAttrUserId($userId1);
        $participant->setAttrThreadId($newThread->thread_id);
        $participant->save();

        $participant = app(Participant::class);
        $participant->setAttrUserId($userId2);
        $participant->setAttrThreadId($newThread->thread_id);
        $participant->save();

        return $newThread;
    }
}
