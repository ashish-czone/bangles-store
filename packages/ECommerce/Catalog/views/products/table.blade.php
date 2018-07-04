@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Products</h1>
    @component('crud::elements.search', [
        'url' => '/admin/catalog/products/index',
        'schema' => $schema,
    'keyword'   => true
    ])
        @endcomponent
        @component('crud::elements.table', [
        'records' => $data,
        'headings'=> [
            'id', 'title',
            'image' => [
                'render' => function($product){

                    return $product->image?'<img class="img img-thumbnail" src="'.$product->image->file_thumbnails['SMALL'].'"/>':'';
                },
                'sorting' => false
                ],
            'variant count' => [
                'render' => function($product){
                    return '<mark class="text-danger">'.$product->variants_count.'</mark> variants';
                },
                'sorting' => false
            ],
             'status' => ['render' => function($record){
            return $record->status==\Czone\Cms\Models\Page::STATUS_PUBLISHED?'<p>Published</p><p>'.$record->updated_at.'</p>':'<p>Last Modified</p><p>'.$record->updated_at.'</p>';
        }]
            ],

    'actions' => function($record){

        $links = [];

        if($record->status == \Czone\ECommerce\Catalog\Models\Product::STATUS_PUBLISHED && Auth::user()->hasPermission(\Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCTS_UPDATE))
        {
            $links[]    =   link_to(url('/admin/catalog/products/updateStatus/'.$record->id.'?status='.\Czone\ECommerce\Catalog\Models\Product::STATUS_DRAFT), 'Draft', ['class' => 'btn btn-default']);

        }elseif($record->status == \Czone\ECommerce\Catalog\Models\Product::STATUS_DRAFT && Auth::user()->hasPermission(\Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCTS_UPDATE)){

             $links[]    =   link_to(url('/admin/catalog/products/updateStatus/'.$record->id.'?status='.\Czone\ECommerce\Catalog\Models\Product::STATUS_PUBLISHED), 'Publish', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCTS_UPDATE))
        {
            $links[]    = link_to(url('/admin/catalog/products/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCTS_DELETE))
        {
            $links[] = link_to(url('/admin/catalog/products/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCTS_CREATE)?link_to(url('/admin/catalog/products/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
        @endcomponent
    @endsection