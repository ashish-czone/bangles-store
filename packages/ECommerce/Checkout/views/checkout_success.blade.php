@extends('layouts.app')
@section('content')
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Customer Information</h3>
        </div>
        <div class="panel-body">
            <div class="row">

                <div class="col-md-6">
                    Checkout Done
                    @if($order->status==\Czone\Sales\Models\Order::STATUS_PLACED)
                    <p>Order Placed Successfully</p>
                        <p>Order Reference Number: {{$order->id}}</p>
                    @endif
                </div>
                <div class="col-md-6">
                    <h4>Order Review</h4>
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>

                            </th>
                            <th>
                                Product
                            </th>
                            <th>
                                Price
                            </th>
                            <th>
                                Quantity
                            </th>
                            <th>
                                Total
                            </th>
                        </tr>
                        </thead>

                        @if($order)
                            <tbody>
                            @php $totalTax = 0.0; @endphp
                            @foreach($order->items as $item)
                                @php
                                    $product = $item->orderable;

                                    $totalTax += $item->tax_amount;
                                    // shows total tax with total amount
                                @endphp
                                <tr>
                                    <td>

                                        <img width="150" class="img-responsive img-thumbnail" id="main-image_{{$product->id}}" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['SMALL']:null)}}" />
                                    </td>
                                    <td>
                                        {{$product->title}}
                                    </td>
                                    <td>
                                        {{config('catalog.currency_symbol')}} {{$product->price}}
                                    </td>
                                    <td>
                                        {{$item->quantity}}
                                    </td>
                                    <td>
                                        {{config('catalog.currency_symbol')}} {{$product->price*$item->quantity}}
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="4">Taxes</td>
                                <td>{{config('catalog.currency_symbol')}} {{$totalTax}}</td>
                            </tr>
                            <tr>
                                <td colspan="4">Total</td>
                                <td>{{config('catalog.currency_symbol')}} {{$order->total_amount}}</td>
                            </tr>
                            <tr>
                                <td colspan="4">Total Amount</td>
                                <td>{{config('catalog.currency_symbol')}} {{$order->total_amount+$totalTax}} (including tax)</td>
                            </tr>
                            </tbody>
                        @endif


                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
<script>

</script>
@endpush