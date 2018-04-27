@extends('layouts.app', ['bodyClasses' => 'templateIndex notouch'])
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">
                <!----breadcrumb----->
                <div id="breadcrumb" class="breadcrumb">
                    <div itemprop="breadcrumb" class="container">
                        <div class="row">
                            <div class="col-md-24">
                                <a href="./index.html" class="homepage-link" title="Back to the frontpage">Home</a>
                                <span>/</span>
                                <span class="page-title">Your Shopping Cart</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!----breadcrumb----->

                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header" class="col-md-24">
                                <h1 id="page-title">Shopping Cart</h1>
                            </div>
                            <div id="col-main" class="col-md-24 cart-page content">
                                    <div class="row table-cart">
                                        <div class="wrap-table">
                                            {!! BsForm::open(['route' => 'cart.update', 'id' =>'cartform', 'class'=> 'clearfix']) !!}
                                            <table class="cart-items haft-border">
                                                <colgroup>
                                                    <col class="checkout-image">
                                                    <col class="checkout-info">
                                                    <col class="checkout-price">
                                                    <col class="checkout-quantity">
                                                    <col class="checkout-totals">
                                                </colgroup>
                                                <thead>
                                                <tr class="top-labels">
                                                    <th>
                                                        Items
                                                    </th>
                                                    <th>
                                                        Price
                                                    </th>
                                                    <th>
                                                        Qty
                                                    </th>
                                                    <th>
                                                        SubTotal
                                                    </th>
                                                    <th>
                                                        &nbsp;
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if($cart)
                                                    @foreach($cart->cartItems as $item)
                                                        @php
                                                            $product = $item->cartable;
                                                        @endphp
                                                        <tr class="item donec-condime-fermentum">
                                                    <td class="title text-left">
                                                        <ul class="list-inline">
                                                            <li class="image">
                                                                <a href="{{route('product.view', $item->cartable_type == 'products'?['product' => $product->slug]:['product' => $product->product->slug, 'variant' => $product->id])}}">
                                                                    <img src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_SMALL]:NULL)}}" alt="Donec condime fermentum">
                                                                </a>
                                                            </li>
                                                            <li class="link">
                                                                <a href="{{route('product.view', $item->cartable_type == 'products'?['product' => $product->slug]:['product' => $product->product->slug, 'variant' => $product->id])}}">
                                                                    <span class="title-5">{{$product->title}}</span>
                                                                </a>
                                                                <br>
                                                                <span class="variant_title">SKU: {{$product->sku}}</span>
                                                                <br>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                    <td class="title-1">
                                                        {{$product->formatted_price}}
                                                    </td>
                                                    <td>
                                                        {!! BsForm::hidden('cartItems['.$item->id.'][id]', $item->id) !!}
                                                        <input class="form-control input-1 replace" maxlength="5" size="5" id="updates_3947646083" name="cartItems[{{$item->id}}][quantity]" value="{{$item->quantity}}">
                                                    </td>
                                                    <td class="total title-1">
                                                        {{config('catalog.currency_symbol')}} {{$product->price*$item->quantity}}
                                                    </td>
                                                    <td class="action">
                                                        <button type="button" onclick="window.location='{{route('cart.remove', $item->id)}}'"><i class="fa fa-times"></i>Remove</button>
                                                    </td>
                                                </tr>
                                                    @endforeach
                                                @else
                                                    <tr class="item donec-condime-fermentum">
                                                        <td class="text-center" colspan="4">Your cart is empty</td>
                                                    </tr>
                                                @endif

                                                </tbody>
                                                @if($cart)
                                                    <tfoot>
                                                <tr class="bottom-summary">
                                                    <td>
                                                        &nbsp;
                                                    </td>
                                                    <td>
                                                        &nbsp;
                                                    </td>
                                                    <td class="update-quantities">
                                                        <button type="submit" id="update-cart" class="btn btn-2" name="update">Update Qty</button>
                                                    </td>
                                                    <td class="subtotal title-1">
                                                        {{config('catalog.currency_symbol')}} {{$cart->amount}}
                                                    </td>
                                                    <td>
                                                        &nbsp;
                                                    </td>
                                                </tr>
                                                </tfoot>
                                                @endif
                                            </table>
                                            {!! BsForm::close() !!}
                                        </div>
                                    </div>
                                    <div class="clearfix">
                                        <div id="checkout-proceed" class="last1 text-right">
                                            <button onclick="window.location='{{route('checkout.init')}}'" class="btn" type="submit" id="checkout" name="checkout">Proceed to Checkout</button>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

