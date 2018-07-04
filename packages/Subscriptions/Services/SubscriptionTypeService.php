<?php

namespace Czone\Subscriptions\Services;

use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Subscriptions\Models\SubscriptionPlan;

class SubscriptionTypeService
{
    const DURATION_TYPE_YEAR = 'Y';
    const DURATION_TYPE_MONTH = 'M';
    const DURATION_TYPE_DAY = 'D';

    protected $_subscription;
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function getSubscriptionTypes(array $criteria = []){

        $query = SubscriptionPlan::select('subscription_types.subscription_type_id', 'subscription_types.title', 'subscription_types.description', 'subscription_types.duration_type', 'subscription_types.duration', 'subscription_types.amount');
            if(isset($criteria['trial']))
            {
                $query->where('subscription_types.trial', '=', $criteria['trial']);
            }

        $result = $query->get();

        return $result;
    }

    public function getSubscriptionTypeById($subscriptionTypeId){

        return SubscriptionPlan::find($subscriptionTypeId);
    }

    public function addSubscriptionType($subscriptionType){

        $subscriptionTypeObj = SubscriptionPlan::create($subscriptionType);
        return $subscriptionTypeObj;
    }

    public function editSubscriptionType(int $subscriptionTypeId, array $subscriptionType){

        $subscriptionTypeObj = SubscriptionPlan::findOrFail($subscriptionTypeId);
        $subscriptionTypeObj->update($subscriptionType);
        return $subscriptionTypeObj;
    }

    public function deleteSubscriptionType(int $subscriptionTypeId){

        $subscriptionType = SubscriptionPlan::findOrFail($subscriptionTypeId);
        $subscriptionType->delete();
    }

    public function getDurationTypeOptions(){

        return [
            self::DURATION_TYPE_YEAR => 'Years',
            self::DURATION_TYPE_MONTH => 'Months',
            self::DURATION_TYPE_DAY => 'Days'
        ];
    }
}