<?php

namespace Czone\Messages;


use Czone\Core\Api\Module;
use Czone\Core\Api\ModuleRegistry;
use Czone\Core\Api\Utils;
use Czone\Messages\Models\Message;
use Illuminate\Support\ServiceProvider;

class MessageServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/views', 'messages');
    }

    public function register()
    {

        //Register notifications

        $module = new Module('messages');
        $module->setNotifications([
            'messageReceivedNotification' => [
                'event' => Utils::getModelEventName('messages', 'created'),
                'channels' => [
                    'database' => [
                        'body' => 'messages::emails.messageReceivedNotification'
                    ],
                    'mail' => [
                        'subject' => 'New message received',
                        'body' => 'messages::emails.messageReceivedNotification',
                    ]
                ],
                'get_subscribers' => function(Message $message){

                    $participants =  $message->thread->participants()
                            ->with('user')
                            ->where('participants.user_id', '<>', $message->user_id)
                            ->get()
                        ;
                    $users = $participants->pluck('user');
                    return $users;
                }
            ]
        ]);
        ModuleRegistry::addModule('messages', $module);
    }

}