@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Contacts</h1>
    @component('crud::elements.search', [
        'url' => '/admin/contact/contact/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['name', 'email', 'purpose'],
    'actions' => function($record){
        return
        [
            link_to(url('/admin/contact/contact/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']),
            link_to(url('/admin/contact/contact/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link'])
        ];
    },
    {{--'addLink' => link_to(url('/admin/contact/contact/add'), 'Add', ['class' => 'btn btn-primary'])--}}

    ])
    @endcomponent
@endsection