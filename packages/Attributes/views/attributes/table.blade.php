@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Attributes</h1>
    <SearchForm data-react="SearchForm"
                action="{{url('/admin/catalog/products')}}"
                schema="{{json_encode($schema)}}"
    ></SearchForm>
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title'],
    'actions' => function($record){
        $links = [];

        if(Auth::user()->hasPermission(\Czone\Attributes\AttributesConstants::PERM_ATTRIBUTES_UPDATE))
        {
            $links [] = link_to(url('/admin/attributes/attributes/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Attributes\AttributesConstants::PERM_ATTRIBUTES_DELETE))
        {
            $links [] =  link_to(url('/admin/attributes/attributes/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Attributes\AttributesConstants::PERM_ATTRIBUTES_CREATE)?link_to(url('/admin/attributes/attributes/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection