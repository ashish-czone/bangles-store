@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Pages</h1>
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title', 'slug',

     'status' => ['render' => function($record){
            return $record->status==\Czone\ECommerce\Catalog\Models\Product::STATUS_PUBLISHED?'<p>Published</p><p>'.$record->updated_at.'</p>':'<p>Last Modified</p><p>'.$record->updated_at.'</p>';
        }],

        'created_at'],
    'actions' => function($record){

        $links = [];

        if(Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_PAGES_UPDATE))
        {
           $links[] =  link_to(url('/admin/cms/pages/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }
         if(Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_PAGES_UPDATE))
        {
           $links[] =  link_to(url('/admin/cms/pages/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_PAGES_CREATE)?link_to(url('/admin/cms/pages/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection