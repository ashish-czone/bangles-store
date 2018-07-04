<?php

    namespace Czone\Core\Devices\Services;

    use Czone\Core\Devices\Events\DeviceAddedEvent;
    use Czone\Core\Devices\Models\Device;
    use Czone\Core\Users\Models\User;

    class DeviceService
    {
        /**
         * @param User $user
         * @param array $deviceData
         * @return Device
         */
        public function addDeviceOfUser(User $user, array $deviceData): Device
        {
            $deviceData['user_id']  =   $user->id;
            $device     =   new Device();
            $device->fill($deviceData);
            $device->save();
            /**
             * fire events using observer service is not right place for it
             */
            event(new DeviceAddedEvent($device, [
                Device::DATA_DEVICE_TYPE    =>  $device->type
            ]));
            return $device;
        }
    }