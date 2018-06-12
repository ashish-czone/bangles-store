@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>Checkout</h2>
        {!! BsForm::open(['route' => ['checkout.onepage.post',Request::route('key')], 'model' => Session::get(Request::route('key'))]) !!}
        <div class="row">


            <div class="col-md-14">
                <h4>Order details</h4>
                <div class="panel-group accordion" id="accordion">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">1. Shipping Address</a>
                            </h3>
                        </div>
                        <div id="collapseOne" class="panel-collapse collapse in">
                            <div class="panel-body">
                                @if($addresses)
                                    {!! BsForm::select('id', 'Stored Addresses', $addresses->pluck('formatted_address', 'id'), \Auth::user()->default_shipping_address_id, ['id' => 'user-shipping-addresses', 'onchange' => 'javascript:onAddressChange(event, this)', 'placeholder' => 'New Address']) !!}
                                @endif
                                {!! BsForm::text('shippingAddress[address1]',  'Address Line1', null, ['id' => 'shipping_address1']) !!}
                                {!! BsForm::text('shippingAddress[address2]', 'Address Line2', null, ['id' => 'shipping_address2']) !!}
                                {!! BsForm::text('shippingAddress[city]', 'City', null, ['id' => 'shipping_city']) !!}
                                {!! BsForm::text('shippingAddress[state]', 'State', null, ['id' => 'shipping_state']) !!}
                                {!! BsForm::select('shippingAddress[country_code]', 'Country', $countries->pluck('title', 'country_code'), null, ['placeholder' => 'Country', 'id' => 'shipping_country_code']) !!}
                                {!! BsForm::text('shippingAddress[zip]', 'Zip', null, ['id' => 'shipping_zip']) !!}

                                    {!! BsForm::button('Next', ['class' => 'next_section']) !!}
                            </div>
                        </div>
                    </div>


                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">2. Billing Address</a>
                            </h3>
                        </div>
                        <div id="collapseTwo" class="panel-collapse collapse">
                            <div class="panel-body">
                                {!! BsForm::radios('billing_address', null, ['as_shipping' => 'Same as shipping address', 'different' => 'Use a different billing address'], NULL, false, ['onchange'=> 'javascript:billingAddressChanged(event, this)']) !!}
                                @php
                                    $session = Session::get(Request::route('key'));
                                @endphp
                                <div id="billing-address" @if(!isset($session['billing_address'])  || $session['billing_address']=='as_shipping') hidden @endif>

                                    @if($addresses)
                                        {!! BsForm::select('id', 'Stored Addresses', $addresses->pluck('formatted_address', 'id'), \Auth::user()->default_billing_address_id, ['id' => 'user-billing-addresses', 'onchange' => 'javascript:onAddressChange2(event, this)', 'placeholder' => 'New Address']) !!}
                                    @endif
                                    {!! BsForm::text('billingAddress[address1]', 'Address Line1', null, ['id' => 'billing_address1']) !!}
                                    {!! BsForm::text('billingAddress[address2]', 'Address Line2', null, ['id' => 'billing_address2']) !!}
                                    {!! BsForm::text('billingAddress[city]', 'City', null, ['id' => 'billing_city']) !!}
                                    {!! BsForm::text('billingAddress[state]', 'State', null, ['id' => 'billing_state']) !!}
                                    {!! BsForm::select('billingAddress[country_code]', 'Country', $countries->pluck('title', 'country_code'), null, ['id' => 'billing_country_code', 'placeholder' => 'Country']) !!}
                                    {!! BsForm::text('billingAddress[zip]', 'Zip', null, ['id' => 'billing_zip']) !!}

                                </div>
                                {!! BsForm::button('Next', ['class' => 'next_section']) !!}
                            </div>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">3. Payment Method</a>
                            </h3>
                        </div>
                        <div id="collapseThree" class="panel-collapse collapse">
                            <div class="panel-body">

                                @if($paymentMethods)
                                    {!! BsForm::radios('payment_method_id', null, $paymentMethods->pluck('title', 'id')) !!}
                                @endif

                                {!! BsForm::textarea('notes', 'Special instructions for seller', null, ['rows' => 5]) !!}

                            </div>
                        </div>
                    </div>
                </div>
                {!! BsForm::submit('Place Order') !!}
            </div>

            <div class="col-md-10">
                <h4>Review</h4>
                {!! block(\Czone\ECommerce\Cart\Controllers\CartController::class, 'compactCart') !!}
            </div>


        </div>
        {!! BsForm::close() !!}
    </div>

@endsection

@push('style')
    <style>
        .accordion .panel-default > .panel-heading + .panel-collapse > .panel-body {
            margin:0;
        }

        .panel-title > a{
            padding-left: 15px;
            font-size: 18px;
        }
    </style>
@endpush

@push('script')
<script>
    
    $(function () {
        $('.next_section').click(function () {
            $(this).closest('.collapse').collapse('hide');
            $(this).closest('.panel').next().find('.collapse').collapse('show');
        })
    })
    
    function billingAddressChanged(event, ele){
        if(ele.value=='different')
        {
            $('#billing-address').attr('hidden', false)
        }else{
            $('#billing-address').attr('hidden', true)
        }
    }

    var addresses = @json($addresses)

    $(function(){
                if({{isset(\Auth::user()->default_shipping_address_id)?\Auth::user()->default_shipping_address_id:0}})
                {
                    $('#user-shipping-addresses').trigger('onchange');
                    //console.log('event triggered shipping')
                }
            })


    $(function(){
        if({{isset(\Auth::user()->default_billing_address_id)?\Auth::user()->default_billing_address_id:0}})
        {
            $('#user-billing-addresses').trigger('onchange');
            //console.log('event triggered billing')
        }
    })


    function onAddressChange(event, ele)
    {

        var addr = addresses[$(ele).val()];
        let fields = ['address1', 'address2', 'city', 'state', 'country_code', 'zip'];
        _.each(fields, function (item) {
            $('#shipping_'+item).val(addr?addr[item]:'');
        })

    }
    function onAddressChange2(event, ele)
    {

        var addr = addresses[$(ele).val()];
        let fields = ['address1', 'address2', 'city', 'state', 'country_code', 'zip'];
        _.each(fields, function (item) {
            $('#billing_'+item).val(addr?addr[item]:'');
        })

    }
    //# sourceURL=onepage.js
</script>
@endpush