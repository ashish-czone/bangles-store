@extends('layouts.app')
@section('breadcrumbs', \DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::view('checkout::elements.breadcrumbs', 'checkout', Request::route('key')))
@section('content')
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Shipping Address</h3>
        </div>
        <div class="panel-body">
            <div class="row">

                <div class="col-md-6">

                    {!! BsForm::open(['route' => ['checkout.step1.post',Request::route('key')], 'model' => Session::get(Request::route('key'))]) !!}
                    @if($addresses)
                    {!! BsForm::select('id', 'Stored Addresses', $addresses->pluck('formatted_address', 'id'), \Auth::user()->default_shipping_address_id, ['id' => 'user-addresses', 'onchange' => 'javascript:onAddressChange(event, this)', 'placeholder' => 'New Address']) !!}
                    @endif
                    {!! BsForm::text('shippingAddress[address1]',  'Address1', null, ['id' => 'shipping_address1']) !!}
                    {!! BsForm::text('shippingAddress[address2]', 'Address2', null, ['id' => 'shipping_address2']) !!}
                    {!! BsForm::text('shippingAddress[city]', 'City', null, ['id' => 'shipping_city']) !!}
                    {!! BsForm::text('shippingAddress[state]', 'State', null, ['id' => 'shipping_state']) !!}
                    {!! BsForm::select('shippingAddress[country_code]', 'Country', $countries->pluck('title', 'country_code'), null, ['placeholder' => 'Country', 'id' => 'shipping_country_code']) !!}
                    {!! BsForm::text('shippingAddress[zip]', 'Zip', null, ['id' => 'shipping_zip']) !!}
                    {!! BsForm::submit('Continue to payment method') !!}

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
    var addresses = @json($addresses)

    $(function(){
        if({{isset(\Auth::user()->default_shipping_address_id)?\Auth::user()->default_shipping_address_id:0}})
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

         $('#shipping_'+item).val(addr?addr[item]:'');

     })

 }

 //# sourceURL=customerInfo.js
</script>
@endpush