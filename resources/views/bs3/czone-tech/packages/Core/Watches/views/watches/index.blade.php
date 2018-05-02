@extends('layouts.app', [['bodyClasses' => 'templateIndex notouch']])
@section('title')
    My Wishlist
@endsection
@section('content')
<div id="content-wrapper-parent">
    <div id="content-wrapper">
        <!-- Content -->
        <div id="content" class="clearfix">
            <div id="breadcrumb" class="breadcrumb">
                <div itemprop="breadcrumb" class="container">
                    <div class="row">
                        <div class="col-md-24">
                            <a href="./index.html" class="homepage-link" title="Back to the frontpage">Home</a>
                            <span>/</span>
                            <span class="page-title">Wishlist Page</span>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container">
                    <div class="row">
                        <div id="page-header" class="col-md-24">
                            <h1 id="page-title">Wishlist Page</h1>
                        </div>
                        <div id="col-main" class="col-md-24 clearfix">
                            <div class="page page-wishlist">
                                <div class="table-cart">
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
                                                                <a class="image text-left" href="{{route('product.view', $watch->watchable->slug)}}">
                                                                    <img src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($watch->watchable->image?$watch->watchable->image->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_SMALL]:NULL)}}" alt="{{$watch->watchable->title}}">
                                                                </a>
                                                            </li>
                                                            <li class="link">
                                                                <a class="title text-left" href="{{route('product.view', $watch->watchable->slug)}}">{{$watch->watchable->title}}</a>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                    <td class="title-1">
                                                        {{config('catalog.currency_symbol')}} {{$watch->watchable->price}}
                                                    </td>
                                                    <td class="action">

                                                        {!! BsForm::open(['route' => ['watches.delete', $watch->watchable_type, $watch->watchable_id], 'class' => 'contact-form']) !!}

                                                            <button type="submit"><i class="fa fa-times"></i></button>
                                                        {!! BsForm::close() !!}
                                                    </td>
                                                    <td>
                                                        <form action="" method="get">
                                                            <a class="btn" href="{{route('product.view', $watch->watchable->slug)}}">Details</a>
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