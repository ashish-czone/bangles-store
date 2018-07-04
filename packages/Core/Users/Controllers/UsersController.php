<?php

namespace Czone\Core\Users\Controllers;

use Carbon\Carbon;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Czone\Core\Notifications\GenericNotification;
use Czone\Core\Registrations\Models\Registration;
use Czone\Core\Roles\Models\Role;
use Czone\Core\Users\Events\CustomerEmailUpdate;
use Czone\Core\Users\Events\UserEmailUpdate;
use Czone\Core\Users\Events\UserRegistered;
use Czone\Core\Users\Models\User;
use Czone\Core\ValidationTokens\Services\ValidationService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use phpDocumentor\Reflection\Types\Array_;

class UsersController
{
    use CrudControllerTrait;

    public static $_modelClass = User::class;

	protected function assignRole($user)
	{
		if(!$user instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$user = $modelClass::findOrFail($user);
		}


		$roles = Role::where('type', $user->getTable())->get();

		if(\Request::input('roleAssociations'))
		{
			$user->saveRelated(\Request::all(), ['roleAssociations']);

			return redirect()->back()->with('success', 'Updated');
		}

		$submitUrl = '/admin/users/users/assignRole/'.$user->getKey();

		return view('roles::roles.assign_role', compact('roles', 'user', 'submitUrl'));
	}

    protected function getViewNamespace():string{
        return 'users::users';
    }

	protected function add(){
		$modelClass = self::getModelClass();
		$model =  app($modelClass);
		$schema = $model->getFormSchema($model->getFillable());
		$statusOptions = $model->getStatusOptions();
		return response()->view($this->getViewNamespace().'.form', ['schema' => $schema, 'statusOptions' => $statusOptions]);
	}

	protected function delete($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}

		if($model->is_super_admin)
		{
			throw new CustomLogicException('Delete action cannot taken on this user');
		}

		$model->delete();
		if(\Request::ajax() || \Request::wantsJson()){
			return $model;
		}else{
			return \Redirect::back()->with('success', 'Record was deleted');
		}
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
		//$model->email = \Request::input('email');
		//$model->password = \Request::input('password');
		$model->status = \Request::input('status');

		$model->fill(\Request::all())->save();

		$registration = app(Registration::class);
		$registration->fill(\Request::input('registration'));
		$registration->password = \Request::input('registration.password');

		$model->registration()->save($registration);


		//$model->saveRelated(array_except($request->all(), ['registration.password_confirmation']), ['registration']);

		\Event::fire(new UserRegistered($model));

		if(\Request::ajax() || \Request::wantsJson()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Added');
		}
	}


	protected function edit($modelId)
	{
		if(!$modelId){
			$modelId = \Auth::id();
		}
		$modelClass = self::getModelClass();
		$model = $modelClass::findOrFail($modelId);

		if($model->is_super_admin && !\Auth::user()->is_super_admin)
		{
			throw new CustomLogicException('Only a super admin can view this user');
		}

		$statusOptions = $model->getStatusOptions();


		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model, 'statusOptions' => $statusOptions]);
	}

	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}

		if($model->is_super_admin && !\Auth::user()->is_super_admin)
		{
			throw new CustomLogicException('Only a super admin can update this user');
		}

		$rules = $model->getValidationRules(['registration']);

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

		if($model->getKey() == \Auth::id() && (\Request::filled('registration.current_password') || \Request::filled('registration.password') || \Request::filled('registration.password_confirmation')))
		{
			$rules['registration.current_password'] = 'required';
		}

		/**
		 *  if current user wants to update pwd then current pwd is required
		 */


		$this->validate(app(Request::class), $rules);



		if(\Request::filled('registration.password'))
		{
			if(\Auth::user()->is_super_admin)
			{
				$registration = $model->registration;
				$registration->password = \Request::input('registration.password');
				$registration->save();
			}
			elseif(\Hash::check(\Request::input('registration.current_password'), \Auth::user()->registration->password))
			{
				$registration = $model->registration;
				$registration->password = \Request::input('registration.password');
				$registration->save();

			}else{
				throw ValidationException::withMessages(['registration.current_password' => 'Current password is invalid']);
			}

		}

		if(\Request::filled('status'))
		{
			$model->status = \Request::input('status');
		}

		$oldUserMail = $model->registration->email;
		$model->registration()->update(['email' => \Request::input('registration.email')]);

		$model->fill(\Request::all())->save();


		//$model->saveRelated(array_except(\Request::all(), ['registration.*']), ['registration']);

		if($model->registration->email!=$oldUserMail)
		{
			\Event::fire(new UserEmailUpdate($model));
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
                User::$fulltextColumns,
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
                        'label' => 'User Since'
                    ]
                ],
                'data' => $results
            ]);
		}

	}

	public function userProfile()
	{
		return view($this->getViewNamespace().'.profile');
	}

	public function userProfileUpdate()
	{
		$model = \Auth::user();

		$rules = $model->getValidationRules(['registration']);

		if(isset($rules['registration.password']))
		{
			// exclude password rule if user updates other info
			unset($rules['registration.password']);
		}

		if(\Request::filled('registration.current_password') || \Request::input('registration.password') || \Request::input('registration.password_confirmation'))
		{
			$rules['registration.password'] = 'required|max:50|min:6|confirmed';
			$rules['registration.current_password'] = 'required';
		}


		$this->validate(app(Request::class), $rules);



		if(\Request::filled('registration.password'))
		{
			if(\Hash::check(\Request::input('registration.current_password'), $model->registration->password))
			{
				$registration = $model->registration;
				$registration->password = \Request::input('registration.password');
				$registration->save();

			}else{
				throw ValidationException::withMessages(['registration.current_password' => 'Current password is invalid']);
			}

		}

		if(\Request::filled('status'))
		{
			$model->status = \Request::input('status');
		}

		$oldUserMail = $model->registration->email;
		$model->registration()->update(['email' => \Request::input('registration.email')]);

		$model->fill(\Request::all())->save();


		//$model->saveRelated(array_except(\Request::all(), ['registration.*']), ['registration']);

		if($model->registration->email!=$oldUserMail)
		{
			\Event::fire(new UserEmailUpdate($model));
		}

		if(\Request::ajax() || \Request::wantsJson()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}
	}

}