<?php

namespace  Czone\Core\Settings\Controllers;

use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Settings\Models\Setting;
use Czone\Core\Settings\Settings;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
	public static function getModelClass()
	{
		return Setting::class;
	}

    public function config(){

    	// we are taking care of permission @ view level if user doesnt have permission then he/she will not be able to view that section of settings, for permission pls check view

        //Settings::addSegment('Mail Settings', 'settings::elements.mail_settings');
	    //Settings::addSegment('App Settings', 'settings::elements.app_settings');

        //Line below is meant for ordering of settings (or menu) elements. This should be removed from here and
        //go into theme module
        //Settings::order(['Mail Settings', 'Catalog']);
        return view('settings::settings.settings', compact('settings'));
    }

    public function update()
    {
        /*foreach (\Request::input('settings') as $key => $value){
            Setting::where('key', $key)
                ->update(['value' => $value])
                ;
        }
        $settings = Setting::pluck('value', 'key')->toArray();*/
        \Cache::forever('settings', \Request::input('settings'));
        return redirect()->back()->with('success', 'Settings have been updated');
    }
}