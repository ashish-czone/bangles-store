<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 02/02/18
 * Time: 11:18 AM
 */

namespace Czone\Core\Newsletters\Controllers;


use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NewslettersController extends Controller
{
    public function subscribe(){
        /**
         * @var $model \Eloquent
         */
        $modelClass = NewsletterSubscriber::class;
        $model = app($modelClass);
        $model->fill(\Request::all());
        $request = app(Request::class);
        $rules = $model->getValidationRules();
        $this->validate($request, $rules, [
        	'email.unique'  =>  'This email already subscribed'
        ]);
        $model = app($modelClass)->saveRelated(\Request::all());

        if(\Request::ajax()){
            return $model;
        }else{
            return redirect()->back()->with('success', 'Added');
        }
    }
}