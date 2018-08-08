@extends('layouts.app', ['bodyClasses' => 'notouch'])
@section('title')
    My Wishlist
@endsection
@section('content')

    <div class="right-block contact-content col-md-12">
        <h6 class="sb-title"><i class="fa fa-home"></i> Contact Information</h6>
        <div class="row">
            <ul class="right-content col-md-12">
                <li class="title">
                    <h6>Head Office</h6>
                </li>
                <li class="address">
                    <p>
                        5006, Rui Mandi, Sadar Bazaar, Delhi- 110006
                    </p>
                </li>
                <li class="phone">+91-9891062949</li>
                <li class="email"><i class="fa fa-envelope"></i><a href="mailto:info@tajmahalbangle.com">info@tajmahalbangle.com</a></li>
            </ul>
            <ul class="right-content col-md-12">
                <li class="title">
                    <h6>Administration Office</h6>
                </li>
                <li class="address">
                    <p>
                        13, Engineer's Enclave, Ground Floor, Road No. 44, Pitam Pura, New Delhi- 110034
                    </p>
                </li>
                <li class="phone">+91-9891062949</li>
                <li class="email"><i class="fa fa-envelope"></i><a href="mailto:info@tajmahalbangle.com">info@tajmahalbangle.com</a></li>
            </ul>
        </div>
        <div class="row">
            <ul class="right-content col-md-12">
                <li class="title">
                    <h6>Manufacturing Office</h6>
                </li>
                <li class="address">
                    <p>
                        Plot No. 90, Pocket- I, Sec- 2, (DSIIDC) Bawana Industrial Area, New Delhi- 110039
                    </p>
                </li>
                <li class="phone">+91-9891062949</li>
                <li class="email"><i class="fa fa-envelope"></i><a href="mailto:info@tajmahalbangle.com">info@tajmahalbangle.com</a></li>
            </ul>
        </div>

    </div>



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
                    <div class="row">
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
                                                                <a class="image text-left" href="{{route('product.view', $watch->watchable->slug)}}">
                                                                    <img width="{{config('products.thumbnails.SMALL.width')?config('products.thumbnails.SMALL.width'):100}}"  src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($watch->watchable->image?$watch->watchable->image->file_thumbnails['SMALL']:NULL)}}" alt="{{$watch->watchable->title}}">
                                                                </a>
                                                            </li>
                                                            <li class="link">
                                                                <a class="title text-left" href="{{route('product.view', $watch->watchable->slug)}}">{{$watch->watchable->title}}</a>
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