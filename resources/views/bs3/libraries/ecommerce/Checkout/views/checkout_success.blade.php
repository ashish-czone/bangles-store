@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">

            <div class="col-md-12" style="font-size: 2em; font-weight: bold; display: flex;flex-direction: column; align-items: center">
                <h2>
                    @if($paymentError = Session::get('payment_error'))
                        {{$paymentError}}
                    @elseif($order->payment_status==\Czone\Sales\Models\Order::STATUS_PAYMENT_PAID)
                        {{ __('Payment Successful') }}
                    @else
                        {{ __('Thanks for your order') }}!
                    @endif
                </h2>
                @if($order->status==\Czone\Sales\Models\Order::STATUS_PLACED)
                <p>{{ __('Order Placed Successfully') }}</p>
                    <p>{{ __('Order Reference Number') }}: {{$order->id}}</p>
                @endif
            </div>
            <div class="col-md-12">
                <h4>{{ __('Order Review') }}</h4>
               Please view your order details here: <a href="{{route('orders.view', $order->id)}}" title="view order detail">#{{$order->id}}</a>
               {{-- <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>

                        </th>
                        <th>
                            {{ __('Product') }}
                        </th>
                        <th>
                            {{ __('Price') }}
                        </th>
                        <th>
                            {{ __('Quantity') }}
                        </th>
                        <th>{{ __('Tax') }} </th>
                        <th>{{ __('Tax Amount') }}</th>
                        <th>
                            {{ __('Total') }}
                        </th>
                    </tr>
                    </thead>

                    @if($order)
                        <tbody>
                        @foreach($order->items as $item)
                            @php
                                $product = $item->orderable;
                            @endphp
                            <tr>
                                <td>

                                        <img width="150" class="img-responsive img-thumbnail" id="main-image_{{$product->id}}" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['SMALL']:null)}}" />
                                    </td>
                                    <td>
                                        {{$product->product?$product->product->title:$product->title}}
                                    </td>
                                    <td>
                                        {{$product->formatted_price}}
                                    </td>
                                    <td>
                                        {{$item->quantity}}
                                    </td>
                                    <td>
                                        @if($item->taxes)
                                            @foreach($item->taxes as $key=>$itemTax)
                                                <p>{{$itemTax['title'].' '.$itemTax['rate'].'%'}}</p>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        @php $subTotalTax = 0.0; @endphp
                                        @if($item->taxes)
                                            @foreach($item->taxes as $key=>$itemTax)
                                                <p>{{$itemTax['tax']}}</p>
                                                @php $subTotalTax += $itemTax['tax']; @endphp
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        {{\Czone\Core\Api\Utils::getFormattedCurrency(($product->price*$item->quantity)+$subTotalTax)}}
                                    </td>
                                </tr>
                            @endforeach

                            <tr>
                                <td colspan="6">{{ __('Sub Total') }}</td>
                                <td> {{\Czone\Core\Api\Utils::getFormattedCurrency($order->total_amount)}} ({{ __('excluding tax') }})</td>
                            </tr>
                        <tr>
                            <td colspan="6">{{ __('Taxes') }}</td>
                            <td> {{\Czone\Core\Api\Utils::getFormattedCurrency($order->total_tax_amount)}}</td>
                        </tr>
                            @if($order->total_shipping_amount)
                            <tr>
                                <td colspan="6">{{ __('Shipping Charges') }}</td>
                                <td> {{\Czone\Core\Api\Utils::getFormattedCurrency($order->total_shipping_amount)}}</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="6">{{ __('Total Amount') }}</td>
                                <td> {{\Czone\Core\Api\Utils::getFormattedCurrency($order->total_amount+$order->total_tax_amount+$order->total_shipping_amount)}} ({{ __('including tax') }})</td>
                            </tr>
                            </tbody>
                        @endif


                </table>--}}
            </div>
        </div>
    </div>
@endsection
@push('script')
<script>

</script>
@endpush