@extends('layouts.app', ['bodyClasses' => 'notouch'])
@section('title')
    {{'My Account'}}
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
                           'title' => 'My Account',
                           'href'  =>  '#'
                       ]
               ]) !!}

            <section class="content">
                <div class="container">
                    <div class="row">
                        <div id="page-header" class="col-md-24">
                            <h1 id="page-title">My Account</h1>
                        </div>
                        <div class="col-sm-6 col-md-6 sidebar">
                            <div class="group_sidebar">
                                <div class="row sb-wrapper unpadding-top">
                                    <h6 class="sb-title">Account Details</h6>
                                    <span class="mini-line"></span>
                                    <ul id="customer_detail" class="list-unstyled sb-content">
                                        <li>
                                            <address class="clearfix">
                                                <div class="info">
                                                    <i class="fa fa-user" title="update profile"></i>
                                                    <span class="address-group">
                                                        <span class="author">{{Auth::user()->name}}</span>
                                                        <span class="email">{{Auth::user()->registration->email}}</span>
                                                        <span>
                                                            <i onclick="accountUpdate()" class="fa fa-pencil" style="cursor: pointer"></i>
                                                            <span id="account-update" style="@if(!old('name'))display: none"@endif>
                                                                {!! \BsForm::open(['route' => 'customers.update', 'model' => Auth::user()]) !!}
                                                                    {!! \BsForm::text('name', 'Name') !!}

                                                                    {!! BsForm::hidden('registration['.Auth::user()->registration->getKeyName().']', Auth::user()->registration->getKey()) !!}
                                                                    {!! \BsForm::password('registration[current_password]', 'Current Password') !!}
                                                                    {!! \BsForm::password('registration[password]', 'Password') !!}
                                                                    {!! \BsForm::password('registration[password_confirmation]', 'Confirm Password') !!}

                                                                    {!! BsForm::checkbox('subscribe', 'I am happy to receive newsletters.', 1, Auth::user()->registration->subscriber && Auth::user()->registration->subscriber->status==\Czone\Newsletters\Models\NewsletterSubscriber::STATUS_SUBSCRIBED?true:false) !!}
                                                                {!! \BsForm::submit('Submit') !!}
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
                                            <button class="btn btn-1" id="view_address" onclick="window.location='{{route('customers.addresses')}}'">Manage Address ({{$user->addresses_count}})</button>


                                            <button class="btn btn-1" onclick="window.location='{{route('watches.index')}}'">My Wishlist</button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div id="col-main" class="account-page col-sm-18 col-md-18 clearfix">
                            <div id="customer_orders">
                                <h6 class="sb-title">Order history</h6>
                                <span class="mini-line"></span>
                                <div class="row wrap-table">
                                    <table class="table-hover">
                                        <thead>
                                        <tr>
                                            <th class="order_number">
                                                Order
                                            </th>
                                            <th class="date">
                                                Date
                                            </th>
                                            <th class="status">
                                                Order Status
                                            </th>
                                            <th class="payment_status">
                                                Payment Status
                                            </th>
                                            <th class="fulfillment_status">
                                                Fulfillment Status
                                            </th>
                                            <th class="total">
                                                Total
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($orders as $order)
                                            <tr class="odd ">
                                            <td>
                                                <a href="{{route('orders.view', $order->id)}}" title="view order detail">#{{$order->id}}</a>
                                            </td>
                                            <td>
                                                <span class="note">{!! \Czone\Core\Api\Utils::formatDate($order->created_at, \Czone\Core\Api\Utils::DATE_FORMAT_DATE_TIME, '<br/>') !!}</span>
                                            </td>
                                            <td>
                                                <span class="note">{{$order->status}}</span>
                                            </td>
                                            <td>
                                                <span class="status_authorized">{{$order->payment_status}}</span>
                                            </td>
                                            <td>
                                                <span class="@if($order->fulfillment_status==\Czone\Sales\Models\Order::STATUS_FULFILLMENT_UNFULFILLED){{'status_unfulfilled'}}@elseif($order->fulfillment_status==\Czone\Sales\Models\Order::STATUS_FULFILLMENT_FULFILLED){{'text-success'}}@else{{''}}@endif">{{$order->fulfillment_status}}</span>
                                            </td>
                                            <td>
                                                <span class="total"> {{\Czone\ECommerce\Catalog\CatalogHelper::getFormattedPrice($order->total_amount+$order->total_tax_amount+$order->total_shipping_amount)}}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                        </tbody>
                                        @if($orders->hasPages())
                                        <tfoot>
                                            <tr>
                                                <td colspan="6">{{ $orders->links() }}</td>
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