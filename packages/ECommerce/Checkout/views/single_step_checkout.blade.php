@extends('layouts.app')
@section('content')
    <div class="panel panel-primary">
        <div class="panel-heading">
                <h3>Checkout</h3>
        </div>

        <div class="panel-body">
            {!! BsForm::open(['route' => ['checkout.onepage.post',Request::route('key')], 'model' => Session::get(Request::route('key'))]) !!}

            <div class="col-md-4">
                <h4>Shipping Address</h4>
                @if($addresses)
                    {!! BsForm::select('id', 'Stored Addresses', $addresses->pluck('formatted_address', 'id'), \Auth::user()->default_shipping_address_id, ['id' => 'user-shipping-addresses', 'onchange' => 'javascript:onAddressChange(event, this)', 'placeholder' => 'New Address']) !!}
                @endif
                {!! BsForm::text('shippingAddress[address1]', ['html' => 'Address1 <span class="required text-danger">*</span>'], null, ['id' => 'shipping_address1', 'required' => 'required']) !!}
                {!! BsForm::text('shippingAddress[address2]', 'Address2', null, ['id' => 'shipping_address2']) !!}
                {!! BsForm::text('shippingAddress[city]', ['html' => 'City <span class="required text-danger">*</span>'], null, ['id' => 'shipping_city']) !!}
                {!! BsForm::text('shippingAddress[state]', ['html' => 'State <span class="required text-danger">*</span>'], null, ['id' => 'shipping_state']) !!}
                {!! BsForm::select('shippingAddress[country_code]', ['html' => 'Country <span class="required text-danger">*</span>'], $countries->pluck('title', 'country_code'), null, ['placeholder' => 'Country', 'id' => 'shipping_country_code']) !!}
                {!! BsForm::text('shippingAddress[zip]', ['html' => 'Zip <span class="required text-danger">*</span>'], null, ['id' => 'shipping_zip']) !!}

                    <ul>
                        <li>
                            {!! BsForm::radios('billing_address', 'Billing Address', ['as_shipping' => 'Same as shipping address', 'different' => 'Use a different billing address'], NULL, false, ['onchange'=> 'javascript:billingAddressChanged(event, this)']) !!}
                        </li>
                        <li>

                        </li>
                    </ul>
                    @php
                        $session = Session::get(Request::route('key'));
                    @endphp
                    <div id="billing-address" @if(!isset($session['billing_address'])  || $session['billing_address']=='as_shipping') hidden @endif>

                        <h4>Billing Address</h4>

                        @if($addresses)
                            {!! BsForm::select('id', 'Stored Addresses', $addresses->pluck('formatted_address', 'id'), \Auth::user()->default_billing_address_id, ['id' => 'user-billing-addresses', 'onchange' => 'javascript:onAddressChange2(event, this)', 'placeholder' => 'New Address']) !!}
                        @endif
                        {!! BsForm::text('billingAddress[address1]', 'Address1', null, ['id' => 'billing_address1']) !!}
                        {!! BsForm::text('billingAddress[address2]', 'Address2', null, ['id' => 'billing_address2']) !!}
                        {!! BsForm::text('billingAddress[city]', 'City', null, ['id' => 'billing_city']) !!}
                        {!! BsForm::text('billingAddress[state]', 'State', null, ['id' => 'billing_state']) !!}
                        {!! BsForm::select('billingAddress[country_code]', 'Country', $countries->pluck('title', 'country_code'), null, ['id' => 'billing_country_code', 'placeholder' => 'Country']) !!}
                        {!! BsForm::text('billingAddress[zip]', 'Zip', null, ['id' => 'billing_zip']) !!}
                    </div>

            </div>

            <div class="col-md-4">
                <h4>Payment</h4>
                @if($paymentMethods)
                    {!! BsForm::radios('payment_method_id', 'Payment Method', $paymentMethods->pluck('title', 'id')) !!}
                @endif


                <div>
                    {!! BsForm::textarea('notes', 'Special instructions for seller', null, ['rows' => 5]) !!}
                </div>
            </div>

            <div class="col-md-4">
                <h4>Order Review</h4>
                {!! block(\Czone\ECommerce\Cart\Controllers\CartController::class, 'compactCart') !!}

                {!! BsForm::submit('Place Order') !!}
            </div>

            {!! BsForm::close() !!}
        </div>

    </div>

@endsection
@push('script')
<script>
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