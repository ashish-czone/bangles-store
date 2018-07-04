<?php

namespace Czone\Core\Users\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Czone\Core\Users\Events\UserRegistered;
use Czone\Core\Users\Models\User;
use Illuminate\Auth\Events\Registered;
use Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showForm(){
        return view('users::auth.register');
    }

    public function registrationSuccess()
    {
    	return view('users::auth.success');
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function register(\Illuminate\Http\Request $request)
    {
        $this->validator($request->all())->validate();

        event(new UserRegistered($user = $this->create($request->all())));


	    if(!config('users.email_validation'))
	    {
		    $this->guard()->login($user);

		    $url = 'user.edit';

	    }else{
	    	$url = 'user.registrationSuccess';
	    }

	    // if user gets logged in he/she cant access public pages system redirects with 301
	    // email is not verified, thats why we are not login user

	    $msg = !config('users.email_validation')?"Welcome to ".config('app.name')." ".$user->name: 'Registration Successfull';

	    if(\Request::ajax() || \Request::wantsJson()){
		    return $user;
	    }elseif($request->input('redirect_url')){
		    return redirect($request->input('redirect_url'));
	    }else{
		    return redirect()->route($url)->with('success', $msg);
	    }

    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, array_merge([
            'name' => 'required|max:255',
        ], app(User::class)->getValidationRules(['registration'])));
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        $user = app(User::class);
        //$user->email = $data['email'];
        //$user->password = $data['password'];

	    if(!config('users.email_validation')) {
		    $user->status = User::STATUS_ACTIVE;
	    }
	    else{
		    $user->status = User::STATUS_PENDING;
	    }

		$user->registration->password   =   $data['registration']['password'];

	    $user->saveRelated($data, ['registration']);

		// if user checked subscribe then put his/her entry to newslatter subscribe table
	    if(array_key_exists('subscribe', $data) && $data['subscribe'])
	    {
			$subscribe = new NewsletterSubscriber();

		    $subscribe->userable_id = $user->getKey();
		    $subscribe->userable_type = $user->getTable();
		    $subscribe->status = NewsletterSubscriber::STATUS_SUBSCRIBED;
		    $subscribe->save();
	    }

	    return $user;
    }

}
