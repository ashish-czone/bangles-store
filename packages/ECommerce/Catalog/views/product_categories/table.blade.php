@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Product Categories</h1>
    <div class="panel panel-default">
        <div class="panel-heading clearfix">

            @if(Auth::user()->hasPermission(\Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCT_CATEGORIES_CREATE))
                <button class="btn btn-primary pull-right" onclick="window.location.href='{{url('/admin/catalog/product_categories/add')}}'"><i class="fa fa-plus"></i> Add Category</button>
            @endif

        </div>
        <div class="panel-body">
            @foreach($data as $row)
                <div>
                    {{$row->level>0?'|':''}}{{str_repeat('__', $row->level).$row->title}}

                    @if(Auth::user()->hasPermission(\Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCT_CATEGORIES_UPDATE))
                        <a href="javascript:void(0)" onclick="window.location.href='{{url('/admin/catalog/product_categories/edit/'.$row->id)}}'">
                            <i class="fa fa-edit"></i>
                        </a>
                    @endif
                    @if(Auth::user()->hasPermission(\Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCT_CATEGORIES_DELETE))
                        <a class="delete-link" href="{{url('/admin/catalog/product_categories/delete/'.$row->id)}}"><i class="fa fa-remove"></i></a>
                     @endif

                </div>
                @endforeach
        </div>
    </div>
@endsection