<?php

namespace Czone\Listings;


use Czone\Core\Api\Module;
use Czone\Core\Api\Utils;
use Czone\Listings\Models\Listing;
use Illuminate\Support\ServiceProvider;

class ListingServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/views', 'listings');
    }

    public function register()
    {
        $module = new Module('listings');
        $module->setNotifications([
            'matchingListingsPostedNotification' => [
                'event' => Utils::getModelEventName('listings', 'matchingListingsPosted'),
                'channels' => ['mail'],
                'get_subscribers' => function(Listing $listing){
                    if($listing->isDirty('status') && $listing->getAttrStatus() == Listing::STATUS_CLOSED){
                        $users = $listing->bids->each(function ($item, $key){
                            return $item->user;
                        });
                        return array_merge($users, $listing->getAdditionalSubscribers());
                    }
                }
            ]
            ]);
    }
}