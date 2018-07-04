@extends('layouts.app')
@section('content')
<h1 class="text-primary">List: Questions</h1>
@component('crud::elements.search', [
        'url' => '/admin/questionnaire/questions/index',
        'schema' => $schema,
    'keyword'   => true
    ])
@endcomponent
@component('crud::elements.table', [
'records' => $data,
'headings'=> ['id', 'description'],
    'actions' => function($record){
     $links = [];

        if(Auth::user()->hasPermission(\Czone\Questionnaire\QuestionnaireConstants::PERM_QUESTIONS_UPDATE))
        {
           $links[] =   link_to(url('/admin/questionnaire/questions/edit/'.$record->getKey()), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Questionnaire\QuestionnaireConstants::PERM_QUESTIONS_DELETE))
        {
           $links[] =   link_to(url('/admin/questionnaire/questions/delete/'.$record->getKey()), 'delete', ['class' => 'btn btn-default delete-link']);
        }

    return $links;

    },
    'addLink' => Auth::user()->hasPermission(\Czone\Questionnaire\QuestionnaireConstants::PERM_QUESTIONS_CREATE)?link_to(url('/admin/questionnaire/questions/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
@endcomponent
@endsection