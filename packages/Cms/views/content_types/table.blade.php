@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Content Types</h1>
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title', 'created_at'],
    'actions' => function($record){

        $links = [];

        if(Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_CONTENT_TYPES_UPDATE))
        {
           $links[] =  link_to(url('/admin/cms/content_types/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }
         if(Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_CONTENT_TYPES_DELETE))
        {
           $links[] =  link_to(url('/admin/cms/content_types/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_CONTENT_TYPES_CREATE)?link_to(url('/admin/cms/content_types/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection