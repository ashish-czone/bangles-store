<?php

    namespace Czone\Core\Devices\Policies;

    use Czone\Core\Authorization\Services\AuthorizationService;
    use Czone\Core\Devices\Models\Device;
    use Czone\Core\Policies\ModelPolicy;
    use Czone\Core\Users\Models\User;

    class DevicePolicy extends ModelPolicy
    {
        protected $_authorizationService;

        public function __construct(AuthorizationService $authorizationService)
        {
            $this->_authorizationService =   $authorizationService;
        }

        public function add(User $user)
        {
            return $this->_authorizationService->hasPermission($user->id, Device::PERMISSION_CAN_ADD);
        }
    }