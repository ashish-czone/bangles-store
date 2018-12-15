@extends('layouts.app', ['bodyClasses' => 'notouch'])
@section('title')
{{'Order '.$model->id.' Details'}}
@endsection
@section('content')
    <div class="container">
    <div class="row">

                <div class="col-md-18" style="margin-top: 10px">
                    <h1 style="margin-bottom: 10px">Order #{{$model->id}}</h1>

                    <button class="btn" onclick="window.location = '{{route('customers.edit')}}'">My Profile</button>

                    <span style="float: right"> @if($model->invoice)
                            <a href="{{route('orders.invoice', $model->id)}}"><i class="fa fa-file-pdf-o" style="font-size:26px;color:red"></i> Download Invoice</a>

                        @endif

                        <p style="margin-top: 10px">Placed At: {{\Czone\Core\Api\Utils::formatDate($model->created_at, \Czone\Core\Api\Utils::DATE_FORMAT_DATE_TIME), '<br/>'}}</p>

                    </span>


                    <table id="order-details" class="table table-responsive">
                        <thead>
                        <tr>
                            <th></th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Price</th>
                            <th class="text-right">Quantity</th>
                            <th>Tax </th>
                            <th>Tax Amount</th>
                            <th class="text-right">Amount</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if($model->items)

                            @foreach($model->items as $item)

                                <tr>
                                    <td><img width="150" class="img-responsive img-thumbnail" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($item->orderable && $item->orderable->image?$item->orderable->image->file_thumbnails['SMALL']:null)}}" /></td>
                                    <td>
                                        <a style="font-size: 110%;font-weight: 700" @if($item->orderable) href="{{route('product.view', $item->orderable_type == 'products'?['product' => $item->orderable->slug]:['product' => $item->orderable->product->slug, 'variant' => $item->orderable->id])}}" @endif title="">{{$item->title}}</a>
                                        @php
                                                //dd($item->attributes);
                                        @endphp
                                        <div style="font-size: 95%;">
                                        @if($item->attributes)
                                            @php $attributes = []; @endphp
                                            @foreach($item->attributes as $ref)
                                                @php $attributes[] = $ref['title'].': '.$ref['value'];@endphp
                                            @endforeach
                                            {{implode(', ', $attributes)}}
                                        @endif
                                        </div>

                                    </td>
                                    <td>{{$item->sku}}</td>
                                    <td><span class="money">
                                            {{\Czone\Core\Api\Utils::getFormattedCurrency($item->price)}}
                                            </span></td>
                                    <td class="text-right">{{$item->quantity}}</td>
                                    <td class="display-1025-up">
                                        @if($item->taxes)
                                            @foreach($item->taxes as $key=>$itemTax)
                                                <div>{{$itemTax['title'].' '.$itemTax['rate'].'%'}}</div>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        @php $subTotalTax = 0.0; @endphp
                                        @if($item->taxes)
                                            @foreach($item->taxes as $key=>$itemTax)
                                                <div>{{\Czone\Core\Api\Utils::getFormattedCurrency($itemTax['tax'])}}
                                                    <span class="hidden-1025-up">&nbsp;({{$itemTax['title'].' '.$itemTax['rate'].'%'}})</span>
                                                </div>
                                                @php $subTotalTax += $itemTax['tax']; @endphp
                                            @endforeach
                                        @endif
                                    </td>
                                    <td class="text-right"><span class="money">{{\Czone\Core\Api\Utils::getFormattedCurrency(($item->price*$item->quantity)+$subTotalTax)}}</span></td>
                                </tr>
                            @endforeach
                        @endif
                        </tbody>

                        <tfoot>
                        {{--<tr>
                            <td colspan="4">Subtotal</td>
                            <td class="text-right"><span class="money">$963.20</span></td>
                        </tr>




                        <tr>
                            <td colspan="4">Shipping (Free Shipping Above)</td>
                            <td class="text-right"><span class="money">$0.00</span></td>
                        </tr>



                        <tr>
                            <td colspan="4">Tax (CGST 12.5%)</td>
                            <td class="text-right"><span class="money">$120.40</span></td>
                        </tr>--}}

                        <tr class="hidden-1025-up">
                            <td class="text-center"><strong style="font-size: 16px;">Order Summary</strong></td>
                        </tr>
                        <tr>
                            <td colspan="7" class="display-1025-up">Total Price</td>
                            <td class="text-right"><strong><span class="money"> {{\Czone\Core\Api\Utils::getFormattedCurrency($model->total_amount)}}</span> </strong> (excluding tax)</td>
                        </tr>
                        <tr>
                            <td colspan="7" class="display-1025-up">Taxes</td>
                            <td class="text-right"> {{\Czone\Core\Api\Utils::getFormattedCurrency($model->total_tax_amount)}}</td>
                        </tr>
                        @if($model->total_shipping_amount)
                        <tr>
                            <td colspan="7" class="display-1025-up">Shipping Charges</td>
                            <td class="text-right"> {{\Czone\Core\Api\Utils::getFormattedCurrency($model->total_shipping_amount)}}</td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="7" class="display-1025-up"><strong>Total Amount</strong></td>
                            <td class="text-right"><strong><span class="money"> {{\Czone\Core\Api\Utils::getFormattedCurrency($model->total_amount+$model->total_tax_amount+$model->total_shipping_amount)}}</span> </strong> (including tax)</td>
                        </tr>

                        </tfoot>
                    </table>
                    @if($model->notes)<p>Special instructions for seller: {{$model->notes}}</p>@endif


                    @if(($model->status  ==  \Czone\Sales\Models\Order::STATUS_PAID || $model->status  ==  \Czone\Sales\Models\Order::STATUS_PLACED) && !\Carbon\Carbon::now()->greaterThanOrEqualTo(\Carbon\Carbon::parse($model->created_at)->add(\Carbon\CarbonInterval::fromString(config('order.cancel_time').' '.config('order.cancel_period')))))
                        <a class="btn btn-warning" href="{{route('order.cancelOrder', ['order' =>  $model->id])}}">Cancel Order</a>
                    @endif

                    @if($model->status  ==  \Czone\Sales\Models\Order::STATUS_CANCELED)
                        <span>Cancelled</span>
                    @endif
                </div>
                <div class="col-md-6">
                    <h3>Billing Address</h3>
                    <h4>{{$model->billingAddress->name}}</h4>
                    {{--<p class="bold">Payment Status: {{$model->payment_status}}</p>--}}
                    <p>{!! $model->billingAddress->formatted_address !!}</p>
                    <br/>
                    <h3>Shipping Address</h3>
                    <h4>{{$model->shippingAddress->name}}</h4>
                    {{--<p class="bold">Fulfillment Status: {{$model->fulfillment_status}}</p>--}}
                    <p>{!! $model->shippingAddress->formatted_address !!}</p>
                </div>
            </div>


    </div>
@endsection