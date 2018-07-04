@extends('layouts.app')
@section('content')
<div class="cart-view">
    <div class="page-title">
        <h1>Review your Cart</h1>
    </div>
    <div class="cart-table-wrapper">
        {!! BsForm::open(['route' => 'cart.update']) !!}
        <table class="table table-striped cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>
                        &nbsp;
                    </th>
                    <th class="col-numeric">
                        Unit Price
                    </th>
                    <th class="col-center">
                        Quantity
                    </th>
                    <th class="col-numeric">
                        Subtotal
                    </th>
                    <th>&nbsp;</th>
                </tr>
            </thead>

            @if($cart)
                <tbody>
                @foreach($cart->cartItems as $item)
                    @php
                        $product = $item->cartable;
                    @endphp
                    <tr>
                        <td class="product-image">
                            <img width="150" class="img-responsive img-thumbnail" id="main-image" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['SMALL']:NULL)}}"/>
                        </td>
                        <td>
                            <a class="product-name" href="{{route('product.view', $item->cartable_type == 'products'?['product' => $product->slug]:['product' => $product->product->slug, 'variant' => $product->id])}}" title="">{{$product->title}}</a>
                            <div class="text-muted">SKU: {{$product->sku}}</div>
                        </td>
                        <td class="col-numeric">
                            {{$product->formatted_price}}
                        </td>
                        <td class="col-center">
                            {!! BsForm::hidden('cartItems['.$item->id.'][id]', $item->id) !!}
                                {!! Form::number('cartItems['.$item->id.'][quantity]', $item->quantity, ['class' => 'input-text qty']) !!}
                        </td>
                        <td class="col-numeric">
                            {{config('catalog.currency_symbol')}}{{number_format($product->price*$item->quantity, 2)}}
                        </td>
                        <td class="col-delete">
                            <a href="{{route('cart.remove', $item->id)}}"><i class="fa fa-minus-circle"></i></a>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="col-numeric">Total</td>
                    <td class="col-numeric">{{$cart->formatted_amount}}</td>
                    <td></td>
                </tr>
                <tr><td colspan="5" class="text-right">Shipping & taxes calculated at checkout</td><td></td></tr>


            </tbody>
            @endif


        </table>
        @if(!$cart || $cart->cartItems->isEmpty())
            <div class="text-center">Your cart is empty</div>
        @endif

        <div class="dis-flex button-group">
            @if($cart && !$cart->cartItems->isEmpty())
            <button class="btn-primary update-cart-btn">@lang('Update Cart')</button>
            @endif

            @if($cart && $cart->cartItems->count())
                <button type="button" onclick="setLocation('{!! route('checkout.init')  !!}')" class="btn-primary">@lang('Proceed to Checkout')</button>
            @endif
        </div>


        {!! BsForm::close() !!}
    </div>
</div>
    @endsection
@push('script')
