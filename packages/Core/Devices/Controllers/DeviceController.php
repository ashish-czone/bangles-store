<?php

    namespace Czone\Core\Devices\Controllers;

    use App\Http\Controllers\Controller;
    use Czone\Core\Devices\Models\Device;
    use Czone\Core\Devices\Requests\DeviceRequest;
    use Czone\Core\Devices\Services\DeviceService;
    use Czone\Core\Requests\Models\Request;

    class DeviceController extends Controller
    {
        protected $_deviceService;

        public function __construct(DeviceService $deviceService)
        {
            $this->_deviceService   =   $deviceService;
        }

        public function save()
        {
            $deviceData                    =   Request::all();
            $deviceData['device_status']   =   Device::STATUS_ACTIVE;

            return response()->json($this->_deviceService->addDeviceOfUser(\Auth::user(), $deviceData));
        }
    }