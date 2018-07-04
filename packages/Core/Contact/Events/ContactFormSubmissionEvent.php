<?php

namespace Czone\Core\Contact\Events;

use Czone\Core\Contact\Models\ContactSubmission;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class ContactFormSubmissionEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

	public $contactFormSubmission;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(ContactSubmission $contactFormSubmission)
    {
        $this->contactFormSubmission  =   $contactFormSubmission;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
