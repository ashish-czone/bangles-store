@extends('layouts.app')
@section('content')
<div class="panel panel-default">
    <div class="panel-body">
        <h1>{{!isset($model)?'Add':'Edit'}} Survey Attempt</h1>
        {!! BsForm::open([
        'id' => 'surveyForm',
        'url' => (isset($model)?'/admin/surveys/survey_attempts/update/'.$model->getKey():'/admin/surveys/survey_attempts/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null,
        ]) !!}
        {!! \BsForm::select('evaluator_id', 'Evaluator', \Mystery\Evaluators\Models\Evaluator::pluck('name', 'id'), null, ['placeholder'   =>  'Select evaluator']) !!}
        {!! BsForm::hidden('evaluator_type', 'evaluators') !!}
        {!! \BsForm::select('surveyable_id', 'Outlet', \Mystery\Outlets\Models\Outlet::pluck('title', 'id'), null, ['placeholder'   =>  'Select outlet']) !!}
        {!! BsForm::hidden('surveyable_type', 'outlets') !!}
        {!! BsForm::date('survey_date') !!}


        {!! BsForm::submit('Submit') !!}
        {!! BsForm::close() !!}
    </div>
</div>
@endsection