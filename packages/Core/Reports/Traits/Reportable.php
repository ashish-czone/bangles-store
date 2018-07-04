<?php

namespace Czone\Core\Reports\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Czone\Core\Reports\Models\ReportedItem;

trait Reportable
{

    public function reports(){
        return $this->morphMany(ReportedItem::class, 'reportable');
    }

    public function lastReport(){
        return $this->morphOne(ReportedItem::class, 'reportable')
            ->orderBy('reported_items.created_at', 'DESC')
            ->limit(1);
    }


    public function ownerOfReportedItem(){
        if(!method_exists($this, 'user')){
            throw new \Exception('Please define \'ownerOfReportedItem\' method in your model');
        }
        return $this->user();
    }

    public function getOwnerOfReportedItem():Notifiable{
        return $this->ownerOfReportedItem;
    }
}