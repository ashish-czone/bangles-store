@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Banners</h1>
    {{--@component('crud::elements.search', [
        'url' => '/admin/banners/theme_banners/index',
        'schema' => $schema
    ])
    @endcomponent--}}
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['image' =>
        [
            'render' => function($banner){

                if($banner->image)
                {
                    return '<img class="img-responsive" src="'.$banner->image->file_thumbnails['SMALL'].'" />';
                }
            }
        ],
        'status' => ['render' => function($record){
            return $record->status==\Czone\Theme\Banners\Models\ThemeBanner::STATUS_PUBLISHED?'<p>Published</p><p>'.$record->updated_at.'</p>':'<p>Last Modified</p><p>'.$record->updated_at.'</p>';
        }]
     ],
    'actions' => function($record){
    $links= [];
    if(Auth::user()->hasPermission(\Czone\Theme\Banners\BannersConstants::PERM_BANNERS_UPDATE))
    {
        $links[] = link_to(url('/admin/banners/theme_banners/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
    }

    if(Auth::user()->hasPermission(\Czone\Theme\Banners\BannersConstants::PERM_BANNERS_DELETE))
    {
        $links[] = link_to(url('/admin/banners/theme_banners/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
    }
        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Theme\Banners\BannersConstants::PERM_BANNERS_CREATE)?link_to(url('/admin/banners/theme_banners/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection