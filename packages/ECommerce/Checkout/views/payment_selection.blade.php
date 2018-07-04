@extends('layouts.app')
@section('breadcrumbs', \DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::view('checkout::elements.breadcrumbs', 'checkout', Request::route('key')))
@section('content')
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Customer Information</h3>
        </div>
        <div class="panel-body">
            <div class="row">

                <div class="col-md-6">

                    {!! BsForm::open(['route' => ['checkout.step2.post', Request::route('key')], 'model' => Session::get(Request::route('key'))]) !!}

                    @if($paymentMethods)
                        {!! BsForm::radios('payment_method_id', 'Payment Method', $paymentMethods->pluck('title', 'id')) !!}
                    @endif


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
                        @if($addresses)
                            {!! BsForm::select('id', 'Stored Addresses', $addresses->pluck('formatted_address', 'id'), \Auth::user()->default_billing_address_id, ['id' => 'user-addresses', 'onchange' => 'javascript:onAddressChange(event, this)', 'placeholder' => 'New Address']) !!}
                        @endif
                        {!! BsForm::text('billingAddress[address1]', 'Address1', null, ['id' => 'billing_address1']) !!}
                        {!! BsForm::text('billingAddress[address2]', 'Address2', null, ['id' => 'billing_address2']) !!}
                        {!! BsForm::text('billingAddress[city]', 'City', null, ['id' => 'billing_city']) !!}
                        {!! BsForm::text('billingAddress[state]', 'State', null, ['id' => 'billing_state']) !!}
                        {!! BsForm::select('billingAddress[country_code]', 'Country', $countries->pluck('title', 'country_code'), null, ['id' => 'billing_country_code', 'placeholder' => 'Country']) !!}
                        {!! BsForm::text('billingAddress[zip]', 'Zip', null, ['id' => 'billing_zip']) !!}
                    </div>

                    <div>
                        {!! BsForm::textarea('notes', 'Special instructions for seller', null, ['rows' => 5]) !!}
                    </div>

                    {!! BsForm::submit('Complete order') !!}

                    {!! BsForm::close() !!}

                </div>
                <div class="col-md-6">
                    {!! block(\Czone\ECommerce\Cart\Controllers\CartController::class, 'compactCart') !!}
                </div>
            </div>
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
    if({{isset(\Auth::user()->default_billing_address_id)?\Auth::user()->default_billing_address_id:0}})
    {
        $('#user-addresses').trigger('onchange');
        console.log('event triggered')
    }
})


function onAddressChange(event, ele)
{

    var addr = addresses[$(ele).val()];
    let fields = ['address1', 'address2', 'city', 'state', 'country_code', 'zip'];
    _.each(fields, function (item) {
        $('#billing_'+item).val(addr?addr[item]:'');
    })

}
//# sourceURL=payment_selection.js
</script>
@endpush