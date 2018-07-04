<?php

namespace Czone\Core\Reports;

use Czone\Core\Api\Module;
use Czone\Core\Api\ModuleRegistry;
use Czone\Core\Api\Utils;
use Czone\Core\Reports\Models\ReportedItem;
use Czone\Core\Reports\Traits\Reportable;
use Illuminate\Support\ServiceProvider;

class ReportsServiceProvider extends ServiceProvider
{

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/views', 'reports');
    }

    public function register()
    {

        //Register notifications

        $module = new Module('reports');
        $module->setNotifications([
            'itemReportedNotification' => [
                'event' => Utils::getModelEventName('reported_items', 'created'),
                'channels' => [
                    'database' => [
                        'body' => 'reports::emails.itemReportedNotification'
                    ],
                    'mail' => [
                        'subject' => 'Your item was reported',
                        'body' => 'reports::emails.itemReportedNotification'
                    ]
                ],
                'get_subscribers' => function(ReportedItem $reportedItem){
                    return $reportedItem->getReportable()->ownerOfReportedItem;
                }
            ],
            'issueFixedNotification' => [
                'event' => Utils::getModelEventName('reported_items', 'updated'),
                'channels' => [
                    'database' => [
                        'body' => 'reports::emails.issueFixedNotification'
                    ],
                    'mail' => [
                        'subject' => 'Issue with your item fixed',
                        'body' => 'reports::emails.issueFixedNotification'
                    ]
                ],
                'get_subscribers' => function(ReportedItem $reportedItem){
                    if($reportedItem->isDirty('status') && $reportedItem->status == ReportedItem::STATUS_ISSUE_FIXED){
                        return $reportedItem->getReportable()->ownerOfReportedItem;
                    }
                }
            ],
            'issueNotFoundNotification' => [
                'event' => Utils::getModelEventName('reported_items', 'updated'),
                'channels' => [
                    'database' => [
                        'body' => 'reports::emails.issueNotFoundNotification'
                    ],
                    'mail' => [
                        'subject' => 'No Issue found with your item',
                        'body' => 'reports::emails.issueNotFoundNotification'
                    ]
                ],
                'get_subscribers' => function(ReportedItem $reportedItem){
                    if($reportedItem->isDirty('status') && $reportedItem->status == ReportedItem::STATUS_ISSUE_NOT_FOUND){
                        return $reportedItem->getReportable()->ownerOfReportedItem;
                    }
                }
            ]
        ]);
        ModuleRegistry::addModule('reports', $module);
    }

}