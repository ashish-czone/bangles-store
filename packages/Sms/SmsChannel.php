<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 25/4/17
 * Time: 5:21 PM
 */

namespace Czone\Sms;
use GuzzleHttp\Client;
use Illuminate\Notifications\Notification;

class SmsChannel
{

    const API_URI = 'http://bulksmsindia.mobi/sendurlcomma.aspx';

    protected $client;

    /**
     * The phone number notifications should be sent from.
     *
     * @var string
     */
    protected $from;

    /**
     * Create a new Nexmo channel instance.
     *
     * @param  \Nexmo\Client  $nexmo
     * @param  string  $from
     * @return void
     */
    public function __construct(Client $client)
    {
        $this->from = 'LVBYND';
        $this->client = $client;
    }

    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return \Nexmo\Message\Message
     */
    public function send($notifiable, Notification $notification)
    {
        if (! $to = $notifiable->routeNotificationFor('sms')) {
            return;
        }

        $message = $notification->toSms($notifiable);

        if (is_string($message)) {
            $message = new SmsMessage($message);
        }

        $response = $this->client->get(self::API_URI, [
            'query' => [
                'user' => '20083275',
                'pwd' => 'gurkdi',
                'senderid' => $this->from,
                'mobileno' => $to,
                'msgtext' => trim($message->content),
            ]

        ]);
        //$body = $response->getBody()->getContents();
        return $response;
    }

}