<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 17/04/18
 * Time: 6:05 PM
 */

namespace Czone\Surveys\Controllers;


use Czone\Core\Api\BaseModel;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\Media\Models\Media;
use Czone\Surveys\Models\Survey;
use Czone\Surveys\Models\SurveyAttempt;
use Czone\Surveys\Models\SurveyAttemptAnswer;
use Czone\Surveys\Models\SurveySubmission;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Mystery\Evaluators\Models\Evaluator;
use Mystery\Outlets\Models\Outlet;

class SurveyAttemptsController extends Controller
{

    use CrudControllerTrait;

    protected function index()
    {
        $modelClass = self::getModelClass();
        $results = $modelClass
            ::applyFilters(\Request::input('filters', []))
	        ->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
            ->with('evaluator', 'surveyable')
            ->paginate();
        if(\Request::ajax() || \Request::wantsJson()){
            return $results;
        }else{
            $model =  app($modelClass);
            return response()->view($this->getViewNamespace().'.table', ['schema' => [
	            'evaluator_id' => [
		            'ui:widget' => 'select',
		            'list' => app(Evaluator::class)->pluck('name', 'id'),
		            'label' =>  'Evaluator'
	            ],
	            'surveyable_id' => [
		            'ui:widget' => 'select',
		            'list' => app(Outlet::class)->pluck('title', 'id'),
		            'label' =>  'Outlet'
	            ],
	            'status' => [
		            'ui:widget' => 'select',
		            'list' => app(SurveyAttempt::class)->getStatusOptions(),
		            'label' =>  'Status'
	            ],
	            'survey_date' => [
		            'ui:widget' => 'range',
		            'type' => 'date',
		            'label' => 'Survey Date'
	            ]
            ], 'data' => $results]);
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
        $rules = $model->getValidationRules();
        $this->validate($request, $rules);

        $outlet = Outlet::findOrFail(\Request::input('surveyable_id'));
        $survey = Survey::findOrFail($outlet->client->survey_id);
        $surveyAttempt = app(SurveyAttempt::class);
        $surveyAttempt->fill(\Request::all());
        $surveyAttempt->survey_id = $survey->id;
        $surveyAttempt->status = SurveyAttempt::STATUS_ASSIGNED;
        $surveyAttempt->save();

        if(\Request::ajax()){
            return $surveyAttempt;
        }else{
            return redirect()->back()->with('success', 'Added');
        }
    }

    protected function view($modelId)
    {
        $surveyAttempt = SurveyAttempt::with([
        	'images',
	        'audios',
	        'videos',
            'survey.surveyCategories' => function($query){
                $query->with([
                    'category',
                    'surveyQuestions' => function($query){
                        $query->with(['question.questionAnswers'])->orderBy('position');
                    }
                ])

	            ->orderBy('position')
                ;
            }

        ])

	        ->findOrFail($modelId);

        if(!$surveyAttempt->survey){
            return redirect()->back()->with('failure', 'The survey associated with this attempt no longer exists');
        }

        if($surveyAttempt->status === SurveyAttempt::STATUS_ACCEPTED){
            return redirect(url('admin/surveys/survey_attempts/viewSubmission', ['survey_attempt_id' => $modelId]));
        }

        $surveyAttemptAnswers = SurveyAttemptAnswer::where('survey_attempt_id', $surveyAttempt->id)
						        ->with('images', 'videos')
					            ->get()
					            ->keyBy('survey_question_id')
        ;

        //dd($surveyAttempt->toArray());
        return response()->view('surveys::survey_attempts.view', compact('surveyAttempt', 'surveyAttemptAnswers'));
    }

    public function saveAnswers($surveyAttemptId){
        $surveyAttempt = SurveyAttempt::findOrFail($surveyAttemptId);


        if($surveyAttempt->status === SurveyAttempt::STATUS_ACCEPTED){
            throw new CustomLogicException('Answers cannot be updated (because the attempt has been accepted)');
        }
        $request = \Request::all();


        $surveyAttempt->saveRelated($request, ['images', 'videos', 'audios', 'surveyAttemptAnswers.images']);

        if(\Request::ajax()){
            return [];
        }else{
            return redirect()->back()->with('success', 'Submitted');
        }

    }


    protected function updateStatus($modelId){


        if(!\Request::input('status')){
            throw new \Exception('No \'status\' passed in request', 422);
        }
        $modelClass = self::getModelClass();
        $model = $modelClass::findOrFail($modelId);


        $model->status = \Request::input('status');
        $model->save();

        if(\Request::input('status') == SurveyAttempt::STATUS_ACCEPTED){
            $model->createSnapshot();
        }
        if(\Request::ajax()){
            return [];
        }else{
            return redirect()->back()->with('success', 'Status updated');
        }
    }

    public function viewSubmission($surveyAttemptId){
        $surveyAttempt = SurveyAttempt::with('images', 'videos', 'audios')
            ->findOrFail($surveyAttemptId)
        ;
        $surveySubmissions = SurveySubmission::whereHas('surveyAttemptAnswer', function ($query) use($surveyAttempt){
            $query->where('survey_attempt_id', $surveyAttempt->id);
        })
            ->with(['surveyAttemptAnswer' => function($query){
                $query->with('images', 'videos');
            }])
            ->orderBy('category_position')
            ->orderBy('question_position')
            ->get()

        ;

        return view('surveys::survey_attempts.viewSubmission', compact('surveySubmissions', 'surveyAttempt'));
    }
}