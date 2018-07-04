@extends('layouts.app')
@section('title')
    Search results for '{{\Request::route('term')}}'
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3>Products matching your search term '{{\Request::route('term')}}'</h3>
                </div>
                <div class="panel-body">

                    @if($products->isEmpty())
                        No Products Found
                    @else
                        @component('catalog::blocks.products_sorting')
                        @endcomponent
                        {{ $products->links() }}
                        @component('catalog::blocks.products_grid', ['products' => $products])
                        @endcomponent
                        {{ $products->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>



@endsection
