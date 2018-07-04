<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 25/12/17
 * Time: 2:33 PM
 */

namespace Czone\ECommerce\Customers\Controllers;


use Carbon\Carbon;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\ECommerce\Customers\Models\Customer;
use Czone\Core\ValidationTokens\Services\ValidationService;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpKernel\Exception\HttpException;

class EmailValidationController extends Controller
{

    protected $validationService;

    public function __construct(ValidationService $validationService)
    {
        $this->validationService = $validationService;
    }


    public function activate($token)
    {
        $token = $this->validationService->validateToken($token, \Request::input('purpose', 'email_validation'));

        if (!$token) {
            throw new HttpException(450, 'This token has expired or is invalid');
        }

        $user = $token->userable;

        $user->status = Customer::STATUS_ACTIVE;

	    if(!$user->email_verified_at)
	    {
		    $user->email_verified_at    =   Carbon::now();
	    }

        $user->save();

	    if(\Request::ajax()){
		    return $user;
	    }else{
		    return redirect()->route('customer.login')->with('success', 'Account verified successfully, Please login');
	    }

    }

}