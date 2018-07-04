@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Menus</h1>
    @component('crud::elements.search', [
        'url' => '/admin/menus/menus/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title'],
    'actions' => function($record){
        return
        [
            link_to(url('/admin/menus/menu_items/add?menu_id='.$record->id), 'menu items', ['class' => 'btn btn-default']),
            link_to(url('/admin/menus/menus/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']),
            link_to(url('/admin/menus/menus/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link'])
        ];
    },
    'addLink' => link_to(url('/admin/menus/menus/add'), 'Add', ['class' => 'btn btn-primary'])

    ])
    @endcomponent
@endsection