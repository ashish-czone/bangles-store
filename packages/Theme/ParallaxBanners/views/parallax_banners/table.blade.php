@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Parallax Banners</h1>
    @component('crud::elements.search', [
        'url' => '/admin/parallax_banners/parallax_banners/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['image' => [
    'render' => function($record){
        if($record->image)
        {
            return '<img class="img-thumbnail" src="'.$record->image->file_thumbnails['SMALL'].'">';
        }

        return NULL;
    }
    ], 'text'],
    'actions' => function($record){
        return
        [
            link_to(url('/admin/parallax_banners/parallax_banners/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']),
            link_to(url('/admin/parallax_banners/parallax_banners/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link'])
        ];
    },

    'addLink' => link_to(url('/admin/parallax_banners/parallax_banners/add'), 'Add', ['class' => 'btn btn-primary'])

    ])
    @endcomponent
@endsection