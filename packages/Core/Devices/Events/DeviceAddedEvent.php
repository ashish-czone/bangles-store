<?php

    namespace Czone\Core\Devices\Events;

    use Czone\Core\Devices\Models\Device;
    use Czone\Core\Notifications\AbstractEvent;
    use Czone\Core\Users\Models\User;

    class DeviceAddedEvent extends AbstractEvent
    {
        protected $_device, $_data;

        public function __construct(Device $device, array $data = [])
        {
            $this->_device  =   $device;
            $this->_data    =  $data;
        }

        public function getData()
        {
            return $this->_data;
        }

        public function setData(array $data)
        {
            return $this->_data = $data;
        }

        public function getSubscribers(array $data): array
        {
            return [User::findOrFail($this->_device->user_id)];
        }

        /**
         * @param int $period
         * @return array
         */

        public function getEvents(int $period): array
        {
            return [];
        }
    }