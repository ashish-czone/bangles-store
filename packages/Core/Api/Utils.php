<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 19/09/17
 * Time: 3:11 PM
 */

namespace Czone\Core\Api;
use Czone\Core\Api\Controllers\UtilsController;
use Czone\Core\Api\Policies\CrudModelPolicy;
use Illuminate\Support\Collection;
use Route;

class Utils
{

    public static function addUtilityRoutes()
    {
        Route::get('/get-timezones', ['as' => 'utils.timezones', 'uses' => UtilsController::class.'@getTimeZones']);
        Route::get('/get-countries', ['as' => 'utils.contries', 'uses' => UtilsController::class.'@getCountries']);
        Route::get('/get-payment-methods', ['as' => 'utils.payment-methods', 'uses' => UtilsController::class.'@getPaymentMethods']);
        Route::get('/get-company-types', ['as' => 'utils.company-types', 'uses' => UtilsController::class.'@getCompanyTypes']);
        Route::get('/get-transport-types', ['as' => 'utils.transport-types', 'uses' => UtilsController::class.'@getTransportTypes']);

        Route::get('/get-categories', ['as' => 'utils.categories', 'uses' => UtilsController::class.'@getCategories']);

    }



    public static function addCrudRoutes($controllerClass, $modelClass = null, $additionalRoutes = [], $areas = []){

        if(!$modelClass){
            $modelClass = $controllerClass::$_modelClass;
        }

        if(!\Gate::getPolicyFor($modelClass)){
            \Gate::policy($modelClass, CrudModelPolicy::class);
        }

        /**
         * @var $model \Eloquent
         */
        $model = app($modelClass);
        $table = $model->getTable();

        Route::model($table, $modelClass);

        if(empty($areas)){
            $areas = config('users.areas');
        }


        foreach ($areas as $area => $areaOptions){
            Route::group(['prefix' => $areaOptions['prefix']? $areaOptions['prefix']."/".$table: $table], function() use($table, $area, $controllerClass, $modelClass, $additionalRoutes){
                // LIST
                Route::get('/', ['as' => $table.".$area.index", 'uses' => $controllerClass."@{$area}Index", 'middleware'  =>  "can:viewAll,$modelClass,$modelClass"])
                ;

                // OWN LIST
                Route::get('/own', ['as' => $table.".$area.own", 'uses' => $controllerClass."@{$area}Own", 'middleware'  =>  "can:viewOwn,$modelClass,$modelClass"]);

                // FORM DATA
                Route::get('/getformdata', ['as' => $table.".$area.getformdata", 'uses' => $controllerClass."@{$area}GetFormData"]);

                // VIEW
                Route::get("/{{$table}}", ['as' => $table.".$area.view", 'uses' => $controllerClass."@{$area}View", 'middleware'  =>  'can:view,'.$table])
                    ->where($table, '[0-9]+');

                // SAVE
                Route::post('/', ['as' => $table.".$area.save", 'uses' => $controllerClass."@{$area}Save", 'middleware'  =>  "can:add,$modelClass,$modelClass"]);

                // UPDATE
                Route::post("/{{$table}}", ['as' => $table.".$area.update", 'uses' => $controllerClass."@{$area}Update", 'middleware'  =>  'can:edit,'.$table])
                    ->where($table, '[0-9]+');

                // DELETE
                Route::post("/delete/{{$table}}", ['as' => $table.".$area.delete", 'uses' => $controllerClass."@{$area}Delete", 'middleware'  =>  'can:delete,'.$table])
                    ->where($table, '[0-9]+');;


            });

        }


    }

    public static function getArea():string {
        return config('auth.defaults.guard');
    }

    public static function getModelEventName(string $tableName, string $event, bool $scheduled = false){
        return "eloquent.{$event}: ".$tableName;
    }

    public static function replaceDotsWithProperties($string, $model){
        $parts = explode('->', $string);
        if(isset($parts[1])){
            list($f1, $f2) = $parts;
            return static::replaceDotsWithProperties(str_replace($f1.'->', '', $string), $model->$f1);
        }else{
            return $model->{$parts[0]};
        }

    }

    public static function getResponseFromUrl($url) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        //curl_setopt($ch, CURLOPT_POST, 1);
        //return the transfer as a string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        //WARNING: this would prevent curl from detecting a 'man in the middle' attack
        //curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }

    public static function distance(array $point1, array $point2, $unit = BaseModel::DISTANCE_UNIT_MILES) {
        list($lon1, $lat1) = $point1;
        list($lon2, $lat2) = $point2;
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;

        if ($unit == BaseModel::DISTANCE_UNIT_KM) {
            return round($miles * 1.609344, 0);
        } else if ($unit == BaseModel::DISTANCE_UNIT_MILES) {
            return round($miles, 0);
        }
    }
}