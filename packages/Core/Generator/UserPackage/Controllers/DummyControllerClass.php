<?php

namespace DummyNamespace\Controllers;

use Carbon\Carbon;
use Czone\Core\Api\CrudControllerTrait;
use DummyNamespace\Events\DummyClassNameEmailUpdate;
use DummyNamespace\Events\DummyClassNameRegisteredEvent;
use DummyNamespace\Models\DummyClassName;
use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Czone\Core\Notifications\GenericNotification;
use Czone\Core\Registrations\Models\Registration;
use Czone\Core\Users\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use phpDocumentor\Reflection\Types\Array_;

class DummyControllerClass
{
    use CrudControllerTrait;


    protected function getViewNamespace():string{
        return 'DummyTableName::DummyTableName';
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

		$model->status = \Request::input('status');


		$model->fill(\Request::all())->save();

		$registration = app(Registration::class);
		$registration->fill(\Request::input('registration'));
		$registration->password = \Request::input('registration.password');

		$model->registration()->save($registration);

		\Event::fire(new DummyClassNameRegisteredEvent($model));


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
			\Event::fire(new DummyClassNameEmailUpdate($model));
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
                        'label' => 'DummyClassName Since'
                    ]
                ],
                'data' => $results
            ]);
		}

	}

    protected function suggestions(){
        $DummyTableName = DummyClassName
            ::whereMatch(
                DummyClassName::$fulltextColumns,
                \Request::input('term'),
                'ALL_WORDS'
            )
            ->orWhere('name', 'LIKE', \Request::input('term').'%')
            ->limit(10)
            ->select('*', 'email as value')
            ->get()
        ;

        return $DummyTableName;
    }

    public function userProfile()
    {
        return $this->edit(\Auth::id());
    }


    public function userEdit(){
        return view('DummyTableName::DummyTableName.edit');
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

	    $user->registration->email =  \Request::input('registration.email');

        //$user = $user->saveRelated(\Request::all(), ['registration']);

	    $user->registration->save();
	    $user->save();

	    // if user changes email then send verification mail and set email verified NULL

	    if($user->registration->email!=$oldUserMail)
	    {
		    \Event::fire(new DummyClassNameEmailUpdate($user));
	    }

        //Put user's modified data to laravel session
        \Auth::setUser($user);
        return redirect()->route('DummyUserType.edit')->with('success', 'Profile Updated Successfully');
    }
}