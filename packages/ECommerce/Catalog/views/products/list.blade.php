@extends('layouts.app', ['meta_description' => 'test'])
@section('title')
    Products in {{$category->title}}
@endsection
@section('breadcrumbs', \DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::render('category'))
@section('content')
    <div class="row category-view">
        <div class="col-md-3">
            <div class="heading-wrapper">
                <h1 class="product-filter-title">Shop By</h1>
                <hr/>
            </div>
            @component('catalog::blocks.filters')
                    @endcomponent


        </div>
        <div class="col-md-9">
            <div class="heading-wrapper">
                    <div class="flex-c-m">
                        <h1 class="category-title">{{$category->title}}</h1>
                        @component('catalog::blocks.products_sorting')
                        @endcomponent
                    </div>
                    <hr/>
                </div>
                <div class="panel-body">
                    @component('catalog::blocks.show_filters', compact('attributes'))
                    @endcomponent

                    @if($products->isEmpty())
                        No Products Found
                    @else

                        {{ $products->links() }}
                        @component('catalog::blocks.products_grid', ['products' => $products])
                        @endcomponent
                        {{ $products->links() }}
                    @endif
                </div>
            </div>
    </div>



@endsection