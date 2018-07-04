@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Testimonials</h1>
    {{--@component('crud::elements.search', [
        'url' => '/admin/banners/theme_banners/index',
        'schema' => $schema
    ])
    @endcomponent--}}
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['image' =>
        [
            'render' => function($record){
                if($record->image)
                {
                    return '<img class="img-responsive" src="'.$record->image->file_thumbnails['SMALL'].'" />';
                }
            }
        ],
        'testimonial_name',
        'status' => ['render' => function($record){
            return $record->status==\Czone\Theme\Testimonials\Models\Testimonial::STATUS_PUBLISHED?'<p>Published</p><p>'.$record->updated_at.'</p>':'<p>Last Modified</p><p>'.$record->updated_at.'</p>';
        }]
     ],
    'actions' => function($record){
    $links= [];
    if(Auth::user()->hasPermission(\Czone\Theme\Testimonials\TestimonialConstants::PERM_TESTIMONIAL_UPDATE))
    {
        $links[] = link_to(url('/admin/testimonials/testimonials/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
    }

    if(Auth::user()->hasPermission(\Czone\Theme\Testimonials\TestimonialConstants::PERM_TESTIMONIAL_DELETE))
    {
        $links[] = link_to(url('/admin/testimonials/testimonials/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
    }
        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Theme\Testimonials\TestimonialConstants::PERM_TESTIMONIAL_CREATE)?link_to(url('/admin/testimonials/testimonials/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection