@extends('layouts.app', ['bodyClasses' => 'templateCart notouch'])
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">
                <!----breadcrumb----->
            {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                   [
                       'title' =>  'Home',
                       'href'  =>  route('home')
                   ],
                   [
                       'title' => 'Your Shipping Cart',
                       'href'  =>  '#'
                   ]
           ]) !!}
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
                                                    <td class="title text-left" data-title="Item">
                                                        <ul class="list-inline">
                                                            <li class="image">
                                                                <a href="{{route('product.view', $product->product?['product' => $product->product->slug, 'variant' => $product->id]:['product' => $product->slug])}}">
                                                                    <img width="{{config('products.thumbnails.SMALL.width')?config('products.thumbnails.SMALL.width'):100}}" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['SMALL']:NULL)}}" alt="{{$product->image && $product->image->alt?$product->image->alt:$product->title}}">
                                                                </a>
                                                            </li>
                                                            <li class="link">
                                                                <a href="{{route('product.view', $product->product?['product' => $product->product->slug, 'variant' => $product->id]:['product' => $product->slug])}}">
                                                                    <span class="title-5">{{$product->product?$product->product->title:$product->title}}</span>
                                                                </a>
                                                                @if($product->attributeValues->isNotEmpty())
                                                                    <br/>
                                                                    @foreach($product->attributeValues as $index => $attribute)
                                                                        <span>{{$attribute->attribute->title}}: {{$attribute->title}}</span>@if($index<$product->attributeValues->count()-1),@endif
                                                                    @endforeach
                                                                @endif
                                                                <br>
                                                                <span class="variant_title">SKU: {{$product->sku}}</span>
                                                                <br>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                    <td class="title-1" data-title="Price">
                                                        {{$product->formatted_price}}
                                                    </td>
                                                    <td data-title="Quantity">
                                                        {!! BsForm::hidden('cartItems['.$item->id.'][id]', $item->id) !!}
                                                        <input class="form-control input-1 replace" maxlength="5" size="5" id="updates_3947646083" name="cartItems[{{$item->id}}][quantity]" value="{{$item->quantity}}">
                                                        @include('elements.form_element_error', ['attribute' => 'quantity'])
                                                    </td>
                                                    <td class="total title-1" data-title="Sub Total">
                                                        {{\Czone\Core\Api\Utils::getFormattedCurrency($product->price*$item->quantity)}}
                                                    </td>
                                                    <td class="action">
                                                        <a class="cart-close btn btn-default" href="{{route('cart.remove', $item->id)}}" title="Remove This Item" onclick="return confirm('Are you sure you would like to remove this item from the shopping Bag?');"><i class="fa fa-times"></i></a>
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
                                                        <td class="subtotal title-1" data-title="Total">
                                                            {{\Czone\Core\Api\Utils::getFormattedCurrency($cart->amount)}}
                                                        </td>
                                                        <td>
                                                            &nbsp;
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="5">
                                                            <p class="text-info">Tax will be shown, after shipping info is submitted(for INDIA only).</p>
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

