<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 4/6/18
 * Time: 6:37 PM
 */

namespace Czone\Core\Tickets\Subscribers;


use Czone\Core\Api\Utils;
use Czone\Core\Comments\Models\Comment;

class TicketSubscriber {

	public function onCommentPosted(Comment $comment)
	{
		\Mail::send('tickets::emails.ticket_response', ['comment' => $comment, 'replyLink' => \URL::signedRoute('/ticket/response', ['user' => 1])], function($message){

		});
	}

	/**
	 * Register the listeners for the subscriber.
	 *
	 * @param  \Illuminate\Events\Dispatcher  $events
	 */

	public function subscribe($events)
	{
		$events->listen(Utils::getModelEventName('comments', 'created'), self::class.'@onCommentPosted');
	}

}