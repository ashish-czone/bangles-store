@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Attribute Values</h1>
    <SearchForm data-react="SearchForm"
                action="{{url('/admin/catalog/products')}}"
                schema="{{json_encode($schema)}}"
    ></SearchForm>
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title'],
    'actions' => function($record){
        return
        [
            link_to(url('/admin/attributes/attribute_values/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']),
            link_to(url('/admin/attributes/attribute_values/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link'])
        ];
    },
    'addLink' => link_to(url('/admin/attributes/attribute_values/add'), 'Add', ['class' => 'btn btn-primary'])

    ])
    @endcomponent
@endsection