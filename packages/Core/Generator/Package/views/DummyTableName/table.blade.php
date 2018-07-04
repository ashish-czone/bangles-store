@extends('layouts.app')
@section('content')
<h1 class="text-primary">List: DummyTableName</h1>
@component('crud::elements.search', [
        'url' => '/admin/DummyTableName/DummyTableName/index',
        'schema' => $schema,
    'keyword'   => true
    ])
@endcomponent
@component('crud::elements.table', [
'records' => $data,
'headings'=> ['id', 'name'],
    'actions' => function($record){

        return
        [
            link_to(url('/admin/DummyTableName/DummyTableName/edit/'.$record->getKey()), 'edit', ['class' => 'btn btn-default']),
            link_to(url('/admin/DummyTableName/DummyTableName/delete/'.$record->getKey()), 'delete', ['class' => 'btn btn-default delete-link'])
        ];
    },
    'addLink' => link_to(url('/admin/DummyTableName/DummyTableName/add'), 'Add', ['class' => 'btn btn-primary'])

    ])
@endcomponent
@endsection