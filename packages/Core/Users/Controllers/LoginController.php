<?php

namespace Czone\Core\Users\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\TokenAuth\Traits\AuthenticatesViaTokens;
use Czone\Core\Users\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    protected $maxAttempts;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
	    \Config::set('auth.defaults.guard', 'admin');
        $this->maxAttempts = config('users.login.maxAttempts');
        $this->middleware('guest', ['except' => 'logout']);
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        return view('users::auth.login');
    }



    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
    	if($user->status    ==  User::STATUS_PENDING)
	    {
		    $this->guard()->logout();

		    $request->session()->invalidate();

		    throw new CustomLogicException('Account status is not active, please verify it using mail sent or contact admin.');
	    }


	    if(!$user->hasPermission('users.login'))
	    {
		    $this->guard()->logout();

		    $request->session()->invalidate();

		    throw new CustomLogicException('You do not have permission to login to this section');
	    }


	    if($request->input('redirect_url'))
	    {
		    return redirect($request->input('redirect_url'));
	    }

        return redirect()->intended('/admin/');
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return \Auth::guard('admin');
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        $this->guard()->logout();

        $request->session()->invalidate();

        return redirect(route('user.login'));
    }
}
