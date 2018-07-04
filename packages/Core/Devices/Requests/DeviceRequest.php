<?php

    namespace Czone\Core\Devices\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class DeviceRequest extends FormRequest
    {
        public function authorize()
        {
            return true;
        }

        public function rules()
        {
            return [
                'device_type'   =>  'required',
                'device_token'  =>  'required'
            ];
        }

        public function messages()
        {
            return [
                'device_type.required'      =>  'Device type is required.',
                'device_token.required'     =>  'Device token is required.'
            ];
        }
    }