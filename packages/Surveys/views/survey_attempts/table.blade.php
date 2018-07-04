@extends('layouts.app')
@section('content')
<h1 class="text-primary">List: Survey Attempts</h1>
@component('crud::elements.search', [
        'url' => '/admin/surveys/survey_attempts/index',
        'schema' => $schema,
    'keyword'   => false
    ])
@endcomponent
@component('crud::elements.table', [
'records' => $data,
'headings'=> ['id', 'survey_date',
    'Evaluator' => [
        'render' => function($row){
            return $row->evaluator->name;
        },
        'sorting' => false
    ],
    'Outlet' => [
        'render' => function($row){
            return $row->surveyable->title;
        },
        'sorting' => false
    ],
    'Client' => [
        'render' => function($row){
            return $row->surveyable->client->name;
        },
        'sorting' => false
    ],
    'status' => [
        'render' => function($row){


                return BsForm::editableSelect('status', $row->getStatusOptions(), $row->status, url('admin/surveys/survey_attempts/updateStatus/'.$row->id), ['identifier' => 'status-'.$row->id]);
        }
    ]
    ],
    'actions' => function($record){
        if($record->status == 'expired'){
            return
        [
            link_to(url('/admin/surveys/survey_attempts/delete/'.$record->getKey()), 'delete', ['class' => 'btn btn-default']),
        ];
        }else{

        $links = [];

        if(Auth::user()->hasPermission(\Czone\Surveys\SurveysConstants::PERM_SURVEY_ATTEMPTS_VIEW))
        {
           $links[] = link_to(url('/admin/surveys/survey_attempts/view/'.$record->getKey()), 'view', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Surveys\SurveysConstants::PERM_SURVEY_ATTEMPTS_UPDATE))
        {
           $links[] = link_to(url('/admin/surveys/survey_attempts/edit/'.$record->getKey()), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Surveys\SurveysConstants::PERM_SURVEY_ATTEMPTS_DELETE))
        {
           $links[] = link_to(url('/admin/surveys/survey_attempts/delete/'.$record->getKey()), 'delete', ['class' => 'btn btn-default delete-link']);
        }

            return  $links;
        }

    },
    'addLink' => Auth::user()->hasPermission(\Czone\Surveys\SurveysConstants::PERM_SURVEY_ATTEMPTS_CREATE)?link_to(url('/admin/surveys/survey_attempts/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
@endcomponent
@endsection