<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 14/02/18
 * Time: 5:40 PM
 */

namespace Czone\Core\Newsletters\Controllers;


use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\Newsletters\Models\NewsletterQueue;
use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Czone\Core\Newsletters\Models\NewsletterTemplate;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NewsletterQueuesController extends Controller
{

    use CrudControllerTrait;

	protected function getViewNamespace():string
	{
		return 'newsletters::newsletter_queues';
	}


	protected function add()
	{
		if($templateId = \Request::input('newsletter_template_id')){
			$template = NewsletterTemplate::findOrFail($templateId);
		}elseif($templateId = \Request::input('newsletter_queue_id')){
			$template = NewsletterQueue::findOrFail($templateId);
		}else{
			$template = new NewsletterQueue();
		}

		return response()->view($this->getViewNamespace().'.form', ['model' => $template, 'action' => 'add']);
	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['model' => $model]);
	}

	protected function index()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', [
				'schema' => [
					'subject' => [
						'ui:widget' => 'text'
					],
					'sender_email' => [
						'ui:widget' => 'text'
					],
					'id' => [
						'ui:widget' => 'range'
					]
				],
				'data' => $results
			]);
		}

	}

	protected function save()
	{
		/**
		 * @var $model \Eloquent
		 */
		$modelClass = self::getModelClass();
		$model = app($modelClass);
		$request = app(Request::class);
		$model->fill($request->except(['send_it']));
		$rules = $model->getValidationRules();

		$rules['send_it'] = 'required';

		if($request->input('send_it')=='later_on')
		{
			$rules['send_on_date']  =   'required';
		}

		$this->validate($request, $rules);

		if($request->input('send_on_date') && $request->input('send_it')=='later_on')
		{
			$model->send_on_date = $request->input('send_on_date');
			$model = $model->saveRelated($request->except(['send_it']));
		}else{
			$model->send_on_date    = NULL;
			$model->processed       = 1;
			$model = $model->saveRelated($request->except(['send_it']));
			$this->send();
		}

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', $model->processed?'Newsletter has been sent':'Added');
		}
	}

	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}

		$request = app(Request::class);

		$rules = $model->getValidationRules();

		$rules['send_it'] = 'required';

		if($request->input('send_it')=='later_on')
		{
			$rules['send_on_date']  =   'required';
		}

		$this->validate($request, $rules);

		if($request->input('send_on_date') && $request->input('send_it')=='later_on')
		{
			$model->send_on_date = $request->input('send_on_date');
			$model->processed       = 0;
			$model = $model->saveRelated($request->except(['send_it']));
		}else{
			$model->send_on_date    = NULL;
			$model->processed       = 1;
			$model = $model->saveRelated($request->except(['send_it']));
			$this->send();
		}

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', $model->processed?'Newsletter has been sent':'Updated');
		}

	}

    protected function send(){

        $subscribers = NewsletterSubscriber::selectRaw('CASE WHEN newsletter_subscribers.email IS NULL THEN registrations.email ELSE newsletter_subscribers.email END as email')
	        ->where('newsletter_subscribers.status', NewsletterSubscriber::STATUS_SUBSCRIBED)
            ->leftJoin('registrations', 'registrations.id', '=', 'newsletter_subscribers.registration_id')
            ->get()
        ;


        if($subscribers->isEmpty()){
            throw new CustomLogicException('No subscribed users yet!');
        }

        \Mail::send('newsletters::emails.newsletter', \Request::all(), function ($mail) use ($subscribers){
            $mail->bcc($subscribers->pluck('email')->toArray())
                ->subject(\Request::input('subject'))
                ->from(\Request::input('sender_email'), \Request::input('sender_name'))
            ;
        });
        if(\Request::ajax() || \Request::wantsJson()){
            return ['success' => 1];
        }else{
            return redirect()->back()->with('success', 'Newsletter has been sent');
        }
    }
}