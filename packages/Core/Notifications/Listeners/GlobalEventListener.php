<?php

    namespace Czone\Core\Notifications\Listeners;

    use Czone\Core\Api\ModuleRegistry;
    use Czone\Core\Notifications\GenericNotification;

    class GlobalEventListener
    {
        public static $notificationSubscribersMap = [];

        public function handle(string $eventName, array $arguments)
        {
            if(strstr($eventName, 'eloquent.booting') || strstr($eventName, 'eloquent.booted') || strstr($eventName, 'eloquent.retrieved')){
                return false;
            }

            $model = $arguments[0];
            $modules = ModuleRegistry::getModules();
            foreach ($modules as $module){
                foreach ($module->getNotifications() as $name => $notification) {
                    if($eventName == $notification['event']){
                        if(isset($notification['interval']) && $notification['interval'] != $model->getScheduledEvent()->getInterval()){
                            continue;
                        }
                        $notifiables = $notification['get_subscribers']($model);
                        if($notifiables){
                            \Notification::send($notifiables, new GenericNotification($name, $model, $notification['channels']));
                        }

                    }
                }
            }
        }
    }

