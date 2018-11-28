@extends('layouts.app', ['bodyClasses' => 'notouch'])
@section('title')
{{ __('My Account') }}
@endsection
@section('content')
    <div id="content-wrapper-parent">
    <div id="content-wrapper">
        <!-- Content -->
        <div id="content" class="clearfix">
            {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                       [
                           'title' =>  __('Home'),
                           'href'  =>  route('home')
                       ],
                       [
                           'title' => __('My Account'),
                           'href'  =>  '#'
                       ]
               ]) !!}

            <section class="content">
                <div class="container">
                    <div class="row">
                        <div id="page-header" class="col-md-24">
                            <h1 id="page-title">{{ __('My Account') }}</h1>
                        </div>
                        <div class="col-sm-9 col-md-6 sidebar">
                            <div class="group_sidebar">
                                <div class="row sb-wrapper unpadding-top">
                                    <h6 class="sb-title">{{ __('Account Details') }}</h6>
                                    <span class="mini-line"></span>
                                    <ul id="customer_detail" class="list-unstyled sb-content">
                                        <li>
                                            <address class="clearfix">
                                                <div class="info">
                                                    <i class="fa fa-user" title="update profile"></i>
                                                    <span class="address-group">
                                                        <span class="author">{{Auth::user()->name}}
                                                            &nbsp;<i style="font-size: 14px; color: #1200ef;cursor: pointer;vertical-align: 0" onclick="accountUpdate()" title="{{ __('Edit Profile') }}" class="fa fa-pencil" style="cursor: pointer"><span style="padding-left:4px;">{{ __('Edit') }}</span></i>
                                                        </span>
                                                        <span class="email">{{Auth::user()->email}}</span>
                                                        <span>
                                                            <span id="account-update" style="@if(!old('name'))display: none"@endif>
                                                                {!! \BsForm::open(['route' => 'customers.update', 'model' => Auth::user()]) !!}
                                                                    {!! \BsForm::text('name', __('Name')) !!}

                                                                    {!! BsForm::hidden('credentials['.Auth::user()->credentials->getKeyName().']', Auth::user()->credentials->getKey()) !!}
                                                                    {!! \BsForm::password('credentials[current_password]', __('Current Password')) !!}
                                                                    {!! \BsForm::password('credentials[password]', __('Password')) !!}
                                                                    {!! \BsForm::password('credentials[password_confirmation]', __('Confirm Password')) !!}

                                                                    {!! BsForm::checkbox('subscribe', __('I am happy to receive newsletters').'.', 1, Auth::user()->subscriber && Auth::user()->subscriber->status==\Czone\Newsletters\Models\NewsletterSubscriber::STATUS_SUBSCRIBED?true:false) !!}
                                                                {!! \BsForm::submit(__('Submit')) !!}
                                                                        {!! BsForm::close() !!}
                                                            </span>
                                                        </span>
												    </span>
                                                </div>
                                                <div class="address">
												<span class="address-group">
												<span class="address1">
                                                    @if($user->default_billing_address)
                                                    {!! $user->default_billing_address->formatted_address !!}
                                                    @endif
                                                    <span class="phone-number"></span>
                                                </span>
												</span>
                                                </div>
                                            </address>
                                        </li>
                                        <li>
                                            <button class="btn btn-1" id="view_address" onclick="window.location='{{route('customers.addresses')}}'">{{ __('Address') }} ({{$user->addresses_count}})</button>


                                            <button class="btn btn-1" onclick="window.location='{{route('watches.index')}}'">{{ __('My Wishlist') }}</button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div id="col-main" class="account-page col-sm-15 col-md-18 clearfix">
                            <div id="customer_orders">
                                <h6 class="sb-title">{{ __('Order history') }}</h6>
                                <span class="mini-line"></span>
                                <div class="row wrap-table">
                                    <table class="table-hover haft-border">
                                        <thead>
                                        <tr>
                                            <th class="date">
                                                {{ __('Date') }}
                                            </th>
                                            <th class="order_number">
                                                {{ __('Order') }}
                                            </th>
                                            <th class="status">
                                                {{ __('Order Status') }}
                                            </th>
                                           {{-- <th class="order">
                                                Description
                                            </th>--}}
                                            <th class="total">
                                                {{ __('Total') }}
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @php $counter = 0; @endphp
                                        @foreach($orders as $order)
                                            @php $counter++; @endphp
                                            <tr class="{{$counter%2==0?'even':'odd'}}">


                                            <td>
                                                <span class="note">{!! \Czone\Core\Api\Utils::formatDate($order->created_at, \Czone\Core\Api\Utils::DATE_FORMAT_DATE_TIME, '<br/>') !!}</span>
                                            </td>
                                                <td>
                                                    <a href="{{route('orders.view', $order->id)}}" title="view order detail">#{{$order->id}}</a>
                                                </td>
                                            <td>
                                                @php
                                                    $orderStatus = Czone\Sales\Models\Order::getStatusOptions();
                                                @endphp
                                                <span class="note">{{ $orderStatus[$order->status] }}</span>
                                            </td>
                                            {{--<td>
                                                <table style="overflow: scroll; height: 10px;">

                                                    @foreach($order->items as $item)
                                                        <tr>

                                                            <td>
                                                                <a href="{{route('product.view', $item->orderable_type == 'products'?['product' => $item->orderable->slug]:['product' => $item->orderable->product->slug, 'variant' => $item->orderable->id])}}" title="">{{$item->title}}</a>
                                                                <br/>
                                                                @if($item->orderable->attributeValuesRef)
                                                                    @foreach($item->orderable->attributeValuesRef as $ref)
                                                                        <p>{{$ref->attributeValue->attribute->title}} : {{$ref->attributeValue->title}}</p>
                                                                    @endforeach
                                                                @endif
                                                            </td>

                                                            <td>
                                                                <a href="{{route('product.view', $item->orderable_type == 'products'?['product' => $item->orderable->slug]:['product' => $item->orderable->product->slug, 'variant' => $item->orderable->id])}}" title="">
                                                                    <img width="80" class="img-responsive img-thumbnail" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($item->orderable->image?$item->orderable->image->file_thumbnails['SMALL']:null)}}" />
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach

                                                </table>
                                            </td>--}}
                                            <td>
                                                <span class="total"> {{\Czone\Core\Api\Utils::getFormattedCurrency($order->total_amount+$order->total_tax_amount+$order->total_shipping_amount)}}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                        </tbody>
                                        @if($orders->hasPages())
                                        <tfoot>
                                            <tr>
                                                <td colspan="4">{{ $orders->links() }}</td>
                                            </tr>
                                        </tfoot>
                                            @endif
                                    </table>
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
@push('script')
    <script>
        function accountUpdate() {
            $('#account-update').toggle();
        }
    </script>
@endpush