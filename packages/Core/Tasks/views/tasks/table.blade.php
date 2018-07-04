@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Tasks</h1>
    @component('crud::elements.search', [
        'url' => '/admin/banners/theme_banners/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> [
    'created_at',
    'title', 'priority' => [
        'render' => function($record){
            return '<span class="label label-info">'.\Czone\Core\Tasks\Models\Task::getPriorityText($record->priority).'</span>';
    }],
    'status'],
    'actions' => function($record){
        $links = [];

        if(Auth::user()->hasPermission(\Czone\Core\Tasks\TasksConstants::PERM_TASKS_UPDATE))
        {
            $links[] = link_to(url('/admin/tasks/tasks/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Core\Tasks\TasksConstants::PERM_TASKS_DELETE))
        {
            $links[] = link_to(url('/admin/tasks/tasks/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }


        return $links;
    },

     'addLink' => Auth::user()->hasPermission(\Czone\Core\Tasks\TasksConstants::PERM_TASKS_CREATE)?link_to(url('/admin/tasks/tasks/add'), 'Add', ['class' => 'btn btn-primary']):''


    ])
    @endcomponent
@endsection