<?php

namespace Czone\ECommerce\Customers\Controllers;

use Carbon\Carbon;
use Czone\Core\Addresses\Models\Address;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Countries\Models\Country;
use Czone\Core\Countries\Models\State;
use Czone\ECommerce\Customers\Events\CustomerEmailUpdate;
use Czone\ECommerce\Customers\Events\CustomerRegisteredEvent;
use Czone\ECommerce\Customers\Models\Customer;
use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Czone\Core\Notifications\GenericNotification;
use Czone\Core\Registrations\Models\Registration;
use Czone\Core\Users\Models\User;
use Czone\Sales\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use phpDocumentor\Reflection\Types\Array_;

class CustomersController
{
    use CrudControllerTrait;


    protected function getViewNamespace():string{
        return 'customers::customers';
    }

    protected function addresses()
    {
    	$user = \Auth::user();
	    $user = $user->with(['addresses', 'default_billing_address', 'default_shipping_address'])->where('id', \Auth::id())->first();

	    $countries = Country::orderBy('title')->pluck('title', 'country_code');
	    $states = State::orderBy('state_name')->pluck('state_name', 'state_name');

	    if(\Request::ajax() || \Request::wantsJson()){
		    return $user;
	    }else{
		    return view($this->getViewNamespace().'.addresses', compact('user', 'countries', 'states'));
	    }
    }

    protected function deleteAddress(int $address_id)
    {
	    $address = Address::where('userable_id', \Auth::id())
		                    ->where('userable_type', \Auth::user()->getTable())
		                    ->where('id', $address_id)
		                    ->firstOrFail();

	    $address->delete();

	    return redirect()->back()->with('success', 'Deleted');
    }

    protected function manageAddresses(Request $request)
    {
    	$addrModel = app(Address::class);
    	$rules['address']  =   $addrModel->getValidationRules();
	    $rules['address']['address_type']  =  'required|max:190';

	    $rules  =   array_dot($rules);

	    $this->validate($request, $rules);

	    if($request->input('address.'.$addrModel->getKeyName()))
	    {
	    	$addrModel = $addrModel->findOrFail($request->input('address.'.$addrModel->getKeyName()));
	    }

	    $addrModel->fill($request->input('address'));

		\Auth::user()->addresses()->save($addrModel);

	    if($request->input('address.default'))
	    {
	    	\Auth::user()->default_billing_address_id       =   $addrModel->getKey();
		    \Auth::user()->default_shipping_address_id      =   $addrModel->getKey();

		    \Auth::user()->save();
	    }

		return redirect()->back()->with('success', 'Updated');
    }

	protected function add(){
		$modelClass = self::getModelClass();
		$model =  app($modelClass);
		$schema = $model->getFormSchema($model->getFillable());
		$statusOptions = $model->getStatusOptions();
		return response()->view($this->getViewNamespace().'.form', ['schema' => $schema, 'statusOptions' => $statusOptions]);
	}

	protected function save()
	{
		/**
		 * @var $model \Eloquent
		 */
		$modelClass = self::getModelClass();
		$model = app($modelClass);
		$model->fill(\Request::all());
		$request = app(Request::class);
		$rules = $model->getValidationRules(['registration']);

		$this->validate($request, $rules);
		/**
		 *  need to create model again becz password confirmation error, which is not a db field, and admin doesnt use fillable
		 */
		$model = app($modelClass);

		$model->status = \Request::input('status');


		$model->fill(\Request::all())->save();

		$registration = app(Registration::class);
		$registration->fill(\Request::input('registration'));
		$registration->password = \Request::input('registration.password');

		$model->registration()->save($registration);

		\Event::fire(new CustomerRegisteredEvent($model));

		//$model->saveRelated(array_except($request->all(), ['registration.password_confirmation']), ['registration'])->save();

		if($request->input('subscribe'))
		{

			$subscribe = new NewsletterSubscriber();

			$subscribe->registration_id = $model->load('registration')->getKey();
			$subscribe->status = NewsletterSubscriber::STATUS_SUBSCRIBED;
			$subscribe->save();

		}

		if(\Request::ajax() || \Request::wantsJson()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Added');
		}
	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::findOrFail($modelId);
		$statusOptions = $model->getStatusOptions();
		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model, 'statusOptions' => $statusOptions]);
	}

	protected function update($model)
	{
		/**
			MUST WORK FOR ADMIN ONLY
		 ***/

		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}

		$rules = $model->getValidationRules();


		if(isset($rules['registration.password']))
		{
			// exclude password rule if user updates other info
			unset($rules['registration.password']);
		}

		if(\Request::filled('registration.current_password') || \Request::input('registration.password') || \Request::input('registration.password_confirmation'))
		{
			$rules['registration.password'] = 'required|max:50|min:6|confirmed';
		}

		/**
		 *  if current user wants to update pwd then current pwd is required
		 */


		if(!\Auth::user()->is_super_admin && (\Request::filled('registration.current_password') || \Request::filled('registration.password') || \Request::filled('registration.password_confirmation')))
		{
			$rules['registration.current_password'] = 'required';
		}

		/**
		 *  if current user wants to update pwd then current pwd is required
		 */

		$this->validate(app(Request::class), $rules);

		if(\Auth::user()->is_super_admin && \Request::filled('registration.password'))
		{
			$model->registration->password = \Request::input('registration.password');
		}

		if(\Request::filled('status'))
		{
			$model->status = \Request::input('status');
		}

		$oldUserMail = $model->registration->email;
		$model->registration->email = \Request::input('registration.email');


		$model->saveRelated(\Request::all(), ['registration']);

		if($model->registration->email!=$oldUserMail)
		{
			\Event::fire(new CustomerEmailUpdate($model));
		}


		if(\Request::ajax() || \Request::wantsJson()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}

	}


	protected function index()
	{
		$modelClass = self::getModelClass();
		$query = $modelClass
			::applyFilters(\Request::input('filters', []))
			;
        if(\Request::input('keyword')){
            $query->whereMatch(
                ['name', 'email', 'status'],
                \Request::input('keyword'),
                'ALL_WORDS'
            );
        }

        $results = $query
            ->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
            ->paginate();

		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', [
                'schema' => [
                    'name' => [
                        'ui:widget' => 'text'
                    ],
                    'id' => [
                        'ui:widget' => 'range'
                    ],
                    'created_at' => [
                        'ui:widget' => 'range',
                        'type' => 'date',
                        'label' => 'Customer Since'
                    ],
                ],
                'data' => $results
            ]);
		}

	}

    protected function suggestions(){
        $customers = Customer
            ::whereMatch(
                Customer::$fulltextColumns,
                \Request::input('term'),
                'ALL_WORDS'
            )
            ->orWhere('name', 'LIKE', \Request::input('term').'%')
            ->limit(10)
            ->select('*', 'email as value')
            ->get()
        ;

        return $customers;
    }

    public function userProfile()
    {
        return $this->edit(\Auth::id());
    }


    public function userEdit(){
    	$user = \Auth::user();
	    $user = $user->with(['default_billing_address', 'default_shipping_address'])
		        ->where('id', $user->id)
		        ->withCount('addresses')
		        ->first();

	    $orders = Order::where('customer_id', \Auth::id())
		    ->orderBy('created_at', 'desc')
		    ->paginate()
	    ;
	    if(\Request::ajax() || \Request::wantsJson()){
		    return $user;
	    }else{
		    return view('customers::customers.profile', compact('user', 'orders'));
	    }
    }

    public function userUpdate(){
        /**
         * @var $user \Eloquent
         * using by frontend user to update their profile
         */
        $user = \Auth::user();
        $user->fill(\Request::all());
        $request = app(Request::class);
        $rules = $user->getValidationRules(['registration']);

	    if(isset($rules['registration.password']))
	    {
	    	// exclude password rule if user updates other info
	    	unset($rules['registration.password']);
	    }

        if($request->input('registration.current_password') || $request->input('registration.password') || $request->input('registration.password_confirmation'))
        {
            $rules['registration.current_password'] = 'required';
            $rules['registration.password'] = 'required|max:50|min:6|confirmed';
        }


        $this->validate($request, $rules);


        if(\Hash::check($request->input('registration.current_password'), \Auth::user()->registration->password))
        {
            $user->registration->password = $request->input('registration.password');
        }
        elseif($request->input('registration.current_password')){

            throw ValidationException::withMessages(['registration.current_password' => "Current password is invalid"]);
        }

        $oldUserMail = $user->registration->email;

	    //$user->registration->email =  \Request::input('registration.email');

        //$user = $user->saveRelated(\Request::all(), ['registration']);

	    $user->registration->save();

	    $user->save();


	    // if user changes email then send verification mail and set email verified NULL

	    if($user->registration->email!=$oldUserMail)
	    {
		    \Event::fire(new CustomerEmailUpdate($user));
	    }

        // if user checked subscribe then put his/her entry to newslatter subscribe table
        $subscribe = NewsletterSubscriber::where('registration_id', $user->registration->getKey())
                        ->first();

        if($request->input('subscribe'))
        {

            if($subscribe){
                $subscribe->status = NewsletterSubscriber::STATUS_SUBSCRIBED;
                $subscribe->save();

            }else{
                $subscribe = new NewsletterSubscriber();

                $subscribe->registration_id = $user->registration->getKey();
                $subscribe->status = NewsletterSubscriber::STATUS_SUBSCRIBED;
                $subscribe->save();
            }
        }else{
            if($subscribe)
            {
                $subscribe->status = NewsletterSubscriber::STATUS_UNSUBSCRIBED;
                $subscribe->save();
            }
        }

        //Put user's modified data to laravel session
        \Auth::setUser($user);
        return redirect()->route('customer.edit')->with('success', 'Profile Updated Successfully');
    }
}