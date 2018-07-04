@extends('layouts.app')
@section('content')

    @php
        $content = \Czone\Cms\Models\ContentType::findOrFail(Request::input('filters.type'));
    @endphp
    <h1 class="text-primary">List: {{$content->title}}</h1>
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title', 'type' => ['render' => function($record){
            return $record->contentType->title;
    }], 'created_at'],
    'actions' => function($record){

        $links = [];

        if(Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_CONTENTS_UPDATE))
        {
           $links[] =  link_to(url('/admin/cms/contents/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }
         if(Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_CONTENTS_DELETE))
        {
           $links[] =  link_to(url('/admin/cms/contents/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_CONTENT_TYPES_CREATE)?link_to(url('/admin/cms/contents/add?filters[type]='.$content->id), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection