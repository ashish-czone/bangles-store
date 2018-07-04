@extends('layouts.app')
@section('content')
<h1 class="text-primary">List: Surveys</h1>
@component('crud::elements.search', [
        'url' => '/admin/surveys/surveys/index',
        'schema' => $schema,
    'keyword'   => false
    ])
@endcomponent
@component('crud::elements.table', [
'records' => $data,
'headings'=> ['id', 'title'],
    'actions' => function($record){

        $links = [];

        if(Auth::user()->hasPermission(\Czone\Surveys\SurveysConstants::PERM_SURVEYS_UPDATE))
        {
           $links[] =  link_to(url('/admin/surveys/survey_categories/add?survey_id='.$record->getKey()), 'Add Category', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Surveys\SurveysConstants::PERM_SURVEYS_UPDATE))
        {
           $links[] = link_to(url('/admin/surveys/surveys/edit/'.$record->getKey()), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Surveys\SurveysConstants::PERM_SURVEYS_DELETE))
        {
           $links[] = link_to(url('/admin/surveys/surveys/delete/'.$record->getKey()), 'delete', ['class' => 'btn btn-default delete-link']);
        }


        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Surveys\SurveysConstants::PERM_SURVEYS_CREATE)?link_to(url('/admin/surveys/surveys/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
@endcomponent
@endsection