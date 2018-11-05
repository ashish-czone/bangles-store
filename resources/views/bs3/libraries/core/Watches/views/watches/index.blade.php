@extends('layouts.app', ['bodyClasses' => 'notouch'])
@section('title')
My Wishlist
@endsection
@section('content')

<div id="content-wrapper-parent">
    <div id="content-wrapper">
        <!-- Content -->
        <div id="content" class="clearfix">
            {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                       [
                           'title' =>  'Home',
                           'href'  =>  route('home')
                       ],
                       [
                           'title' => 'Wish List',
                           'href'  =>  '#'
                       ]
               ]) !!}

            <section class="content">
                <div class="container">
                    <div id="wishlist-page" class="row">
                        <div id="page-header" class="col-md-24">
                            <h1 id="page-title">Wishlist Page</h1>
                        </div>
                        <div id="col-main" class="col-md-24 clearfix">
                            <div class="page page-wishlist">
                                <div class="table-cart">
                                    <button class="btn" onclick="window.location = '{{route('customers.edit')}}'">My Profile</button>
                                    <div class="wrap-table">
                                        <table class="cart-items haft-border">
                                            <thead>
                                            <tr class="top-labels">
                                                <th class="text-left">
                                                    Items
                                                </th>
                                                <th>
                                                    Price
                                                </th>
                                                <th>
                                                    Remove
                                                </th>
                                                <th>
                                                    Add to Cart
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @if(!$watches->isEmpty())
                                                @foreach($watches as $watch)
                                                    <tr class="item wishlist-item">
                                                    <td class="title text-left">
                                                        <ul class="list-inline">
                                                            <li class="image">
                                                                <a class="image text-left" href="{{route('product.view', $watch->watchable->product_id?['product' => $watch->watchable->slug, "variant_id" => $watch->watchable->getKey()]:['product' => $watch->watchable->slug])}}">
                                                                    <img width="{{config('products.thumbnails.SMALL.width')?config('products.thumbnails.SMALL.width'):100}}"  src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($watch->watchable->image?$watch->watchable->image->file_thumbnails['SMALL']:NULL)}}" alt="{{$watch->watchable->title}}">
                                                                </a>
                                                            </li>
                                                            <li class="link">
                                                                <a class="title text-left" href="{{route('product.view', $watch->watchable->product_id?['product' => $watch->watchable->slug, "variant_id" => $watch->watchable->getKey()]:['product' => $watch->watchable->slug])}}">{{$watch->watchable->title}}</a>

                                                                <div style="font-size: 95%;">
                                                                    @if($watch->watchable->attributeValues)
                                                                        @php $attributes = []; @endphp
                                                                        @foreach($watch->watchable->attributeValues as $ref)
                                                                            @php $attributes[] = $ref->attribute->title.': '.$ref['title'];@endphp
                                                                        @endforeach
                                                                        {{implode(', ', $attributes)}}
                                                                    @endif
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                    <td class="title-1">
                                                         {{$watch->watchable->formatted_price}}
                                                    </td>
                                                    <td class="action">

                                                        {!! BsForm::open(['route' => ['watches.delete', $watch->watchable_type, $watch->watchable_id], 'class' => 'contact-form']) !!}

                                                            <button type="submit"><i class="fa fa-times"></i></button>
                                                        {!! BsForm::close() !!}
                                                    </td>
                                                    <td>
                                                        <form action="" method="get">
                                                            <a class="btn" href="{{route('product.view', $watch->watchable->product_id?['product' => $watch->watchable->slug, "variant_id" => $watch->watchable->getKey()]:['product' => $watch->watchable->slug])}}">Details</a>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td class="text-center" colspan="4">- No Records Found -</td>
                                                </tr>
                                            @endif
                                            </tbody>
                                            @if($watches->hasPages())
                                                <tfoot>
                                                <tr>
                                                    <td colspan="4">{{ $watches->links() }}</td>
                                                </tr>
                                                </tfoot>
                                            @endif
                                        </table>
                                    </div>
                                   {{-- <a class="control-label" href="mailto:?subject=http://designshopify.com">Share my wish list via email</a>--}}
                                </div>
                            </div>
                            <!-- /#col-main -->
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection