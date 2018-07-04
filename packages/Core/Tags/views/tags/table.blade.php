@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Tags</h1>
    @component('crud::elements.search', [
        'url' => '/admin/tags/tags/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title', 'slug'],
    'actions' => function($record){
     $links = [];

     if(Auth::user()->hasPermission(\Czone\Core\Tags\TagsConstants::PERM_TAGS_UPDATE))
     {
        $links[] = link_to(url('/admin/tags/tags/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
     }

     if(Auth::user()->hasPermission(\Czone\Core\Tags\TagsConstants::PERM_TAGS_DELETE))
     {
        $links[] = link_to(url('/admin/tags/tags/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
     }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Core\Tags\TagsConstants::PERM_TAGS_CREATE)?link_to(url('/admin/tags/tags/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection