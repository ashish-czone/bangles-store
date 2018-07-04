@extends('layouts.app')
@section('content')
<h1 class="text-primary">List: DummyPluralClassName</h1>
@component('crud::elements.search', [
        'url' => '/admin/DummyTableName/DummyTableName/index',
        'schema' => $schema
    ])
@endcomponent
@component('crud::elements.table', [
'records' => $data,
'headings'=> ['id', 'name', 'status', 'created_at', 'email', 'last_logged_in'],
    'actions' => function($record){
        return
        [
            link_to(url('/admin/DummyTableName/DummyTableName/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']),
            link_to(url('/admin/DummyTableName/DummyTableName/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link'])
        ];
    },
    'addLink' => link_to(url('/admin/DummyTableName/DummyTableName/add'), 'Add', ['class' => 'btn btn-primary'])

    ])
@endcomponent
@endsection