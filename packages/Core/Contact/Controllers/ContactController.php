<?php

namespace Czone\Core\Contact\Controllers;

use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Contact\Events\ContactFormSubmissionEvent;
use Czone\Core\Contact\Models\ContactSubmission;
use Czone\Core\Tasks\Classes\TasksHelper;
use Czone\Core\Tasks\Models\Task;
use Czone\Core\Tasks\Models\TaskParticipant;
use Czone\Core\Tickets\TicketsHelper;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ContactController extends Controller
{
	use ValidatesRequests;

	public static $_modelClass = ContactSubmission::class;

	public function index()
	{
		$modelClass = self::$_modelClass;
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view('contact::contact.table', ['schema' => [
				'name'  =>  [
					'ui:widget' =>  'text'
				],
				'email' =>  [
					'ui:widget' =>  'text'
				]
			], 'data' => $results]);
		}
	}

	public function contactUsForm()
	{
		return view('contact::contact.frontend_form', ['purposes' => ContactSubmission::getPurposeOptions()]);
	}

	public function thank_you()
	{
		return view('contact::contact.thank_you');
	}

	public function save(Request $request, TasksHelper $tasksHelper)
	{
		/**
		 * @var $model \Eloquent
		 */
		$modelClass = self::$_modelClass;
		$model = app($modelClass);
		$model->fill(\Request::all());
		$rules = $model->getValidationRules();
		$this->validate($request, $rules);
		if(\Auth::id())
		{
			$model->user_id =   \Auth::id();
		}

		$model = $model->saveRelated(\Request::all());

		$tasksHelper->createTask('New Contact Submission:'.$model->purpose, $model->body, $model)
            ->addParticipant($model, TaskParticipant::ROLE_OWNER)
            ;

		/*TicketsHelper::create([
			'ticketable_id'    =>  $model->getKey(),
			'ticketable_type'  =>  $model->getTable(),
			'reason'        =>  $model->purpose,
			'description'   =>  $model->body
		], config('contact.receive_emails'));*/

		\Event::fire(new ContactFormSubmissionEvent($model));

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->route('contactUs.thank_you');
		}
	}


}