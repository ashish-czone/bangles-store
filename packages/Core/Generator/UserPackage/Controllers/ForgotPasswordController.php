<?php

namespace DummyNamespace\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\Notifications\GenericNotification;
use DummyNamespace\Models\DummyClassName;
use Czone\Core\Registrations\Models\Registration;
use Czone\Core\ValidationTokens\Services\ValidationService;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //parent::__construct();

        $this->middleware('guest');
    }


    public function showForgotPasswordForm(Request $request){
        return view('DummyTableName::forgot_password.forgot_password');
    }

    public function forgotPassword(Request $request){

        $this->validate($request, [
            'email' => 'required|email'
        ]);

        try{
            $registration = Registration::where('email', \Request::input('email'))->firstOrFail();
	        $user = $registration->userable;
        }catch(\Exception $e){
            throw ValidationException::withMessages(["email"=>"User not found"]);
        }
        /**
         * @var $validationService ValidationService
         */
        $validationService = app(ValidationService::class);
        $validationToken = $validationService->createToken($user, 'reset_password');
        \Notification::send($user, new GenericNotification('DummyTableName::resetPasswordNotification', ['validationToken'   =>  $validationToken, 'user'    =>  $user]));

	    return redirect()->route('DummyUserType.forgotPasswordForm')->with('message', 'We have sent a link on registered email to reset password');
    }

    public function showResetPasswordForm(string $code){

	    $validationService = app(ValidationService::class);
	    $token = $validationService->validateToken($code, 'reset_password');

	    if (!$token) {
		    throw new CustomLogicException('This token has expired or is invalid');
	    }

        return view('DummyTableName::forgot_password.reset_password', ['code' => $code]);
    }

    public function resetPassword($code, Request $request)
    {
        $this->validate($request, [
            'password' => 'required|confirmed|min:6'
        ]);

        $validationService = app(ValidationService::class);
        $token = $validationService->validateToken($code, 'reset_password');

        if (!$token) {
            throw new CustomLogicException('This token has expired or is invalid');
        }

        //Validation rules
        //Update password

	    $registration = $token->userable->registration;
	    $registration->password = $request->input('password');
	    $registration->save();
        return redirect()->route('DummyUserType.login')->with('success', 'Your password has been reset successfully, Please login');

    }

}
