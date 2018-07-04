<?php

namespace DummyNamespace\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Api\Exceptions\CustomLogicException;
use DummyNamespace\Models\DummyClassName;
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
	    \Config::set('auth.defaults.guard', 'DummyVariableName');
        $this->maxAttempts = config('DummyTableName.login.maxAttempts');
        $this->middleware('guest', ['except' => 'logout']);
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        return view('DummyTableName::auth.login');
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
    	if($user->status    ==  DummyClassName::STATUS_PENDING)
	    {
		    $this->guard()->logout();

		    $request->session()->invalidate();

		    throw new CustomLogicException('Account status is not active, please verify it using mail sent or contact admin.');
	    }

	    if(!$user->hasPermission('DummyTableName.login'))
	    {
		    $this->guard()->logout();

		    $request->session()->invalidate();

		    throw new CustomLogicException('You do not have permission to login to this section');
	    }

    	if($request->input('redirect_url'))
	    {
		    return redirect($request->input('redirect_url'));
	    }

        return redirect()->intended(route('DummyUserType.edit'));
    }

}
