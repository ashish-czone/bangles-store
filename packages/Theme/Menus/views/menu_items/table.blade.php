@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Menu Items</h1>
    @component('crud::elements.search', [
        'url' => '/admin/menus/menu_items/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['link', 'link_text', 'menu_id'],
    'actions' => function($record){
        return
        [
            link_to(url('/admin/menus/menu_items/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']),
            link_to(url('/admin/menus/menu_items/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link'])
        ];
    },
    'addLink' => link_to(url('/admin/menus/menu_items/add'), 'Add', ['class' => 'btn btn-primary'])

    ])
    @endcomponent
@endsection