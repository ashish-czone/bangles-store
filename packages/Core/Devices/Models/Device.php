<?php

    namespace Czone\Core\Devices\Models;

    use Eloquent;

    class Device extends Eloquent
    {
        protected $table    =   'devices';
        protected $primaryKey=  'device_id';

        protected $fillable =   ['user_id', 'device_type', 'device_token', 'device_status'];

	    protected $casts    =   [
			'user_id'   =>  'integer'
	    ];

        const DATA_DEVICE_TYPE   = 'device_type';

        const STATUS_ACTIVE     =   1;
        const STATUS_DEACTIVE   =   0;

        const PERMISSION_CAN_ADD        =   'devices.can_add_device';
        const PERMISSION_CAN_EDIT       =   'devices.can_edit_device';
        const PERMISSION_CAN_DELETE     =   'devices.can_delete_device';
        const PERMISSION_CAN_VIEW       =   'devices.can_view_device';
        const PERMISSION_CAN_VIEW_OWN   =   'devices.can_view_own_device';
    }