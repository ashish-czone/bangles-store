@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>{{ __('Checkout') }}</h2>

        <div class="row">

            <div id="review-cart-msg" class="text-warning">{{$reviewCartMessage}}</div>

            <div class="col-md-12">
                <h4>{{ __('Order details') }}</h4>
                <div class="panel-group accordion" id="accordion">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <span  data-id="panel-heading-text" style="display:block;">{{ __('1') }}. {{ __('Shipping Address') }}</span>
                                <a style="display: none" data-id="panel-heading-link" data-toggle="collapse" data-parent="#accordion" href="#collapseOne">{{ __('1') }}. {{ __('Shipping Address') }}</a>
                            </h3>
                        </div>
                        <div id="collapseOne" class="panel-collapse collapse in">
                            <div class="panel-body">
                                {!! BsForm::open(['route' => ['checkout.step1.post',Request::route('key')], 'model' => Session::get(Request::route('key'))]) !!}
                                @if($shippingAddresses)
                                    @php
      // below loop removes <br/> tags form address and place comma in place, due to formatted address in Address Model
                                        $addrCorrection = $shippingAddresses->pluck('formatted_address', 'id')->toArray();
                                        foreach ($addrCorrection as $key => $correction)
                                        {
                                            $addrCorrection[$key] =   str_replace('<br/>', ',', $correction);
                                        }

                                    @endphp
                                    {!! BsForm::select('id', __('Stored Addresses'), $addrCorrection, \Auth::user()->default_shipping_address?\Auth::user()->default_shipping_address->id:NULL, ['id' => 'user-shipping-addresses', 'onchange' => 'javascript:onAddressChange(event, this)', 'placeholder' => 'New Address']) !!}
                                @endif

                                {!! BsForm::text('shippingAddress[name]', ['html' => __('Name').' <span class="required text-danger">*</span>'], null, ['id' => 'shipping_name', 'required' => 'required']) !!}

                                {!! BsForm::text('shippingAddress[phone]', ['html' => __('Phone Number').' <span class="required text-danger">*</span>'], null, ['id' => 'shipping_phone', 'required' => 'required']) !!}

                                {!! BsForm::text('shippingAddress[address1]', ['html' => __('Address Line1').' <span class="required text-danger">*</span>'], null, ['id' => 'shipping_address1', 'required' => 'required']) !!}
                                {!! BsForm::text('shippingAddress[address2]', __('Address Line2'), null, ['id' => 'shipping_address2']) !!}

                                {!! BsForm::select('shippingAddress[country_code]', ['html' => __('Country').' <span class="required text-danger">*</span>'], $countries->pluck('title', 'country_code'), null, ['placeholder' => 'Country', 'id' => 'shipping_country_code', 'required' => 'required', 'onchange' => 'countryChange(this, \'#shipping_state_select\', \'#shipping_state_textbox\')']) !!}

                                <div id="shipping_state_select" style="display: none;">
                                    {!! BsForm::select('shippingAddress[state_india]', ['html' => __('State').' <span class="required text-danger">*</span>'], \Czone\Core\Countries\Models\State::pluck('state_name', 'state_name'), [], ['id' => 'shipping_state_india', 'onchange' => 'javascript:onShippingCityChange()', 'required'=>'required']) !!}
                                </div>

                                <div id="shipping_state_textbox">
                                    {!! BsForm::text('shippingAddress[state]', ['html' => __('State').' <span class="required text-danger">*</span>'], null, ['required' => 'required', 'id' => 'shipping_state']) !!}
                                </div>

                                {!! BsForm::text('shippingAddress[city]', ['html' => __('City').' <span class="required text-danger">*</span>'], null, ['id' => 'shipping_city', 'required' => 'required']) !!}

                                {!! BsForm::text('shippingAddress[zip]', ['html' => __('Zip').' <span class="required text-danger">*</span>'], null, ['id' => 'shipping_zip', 'required' => 'required']) !!}

                                    {!! BsForm::submit(__('Next'), ['class' => 'next_section']) !!}
                                {!! BsForm::close() !!}
                            </div>
                        </div>
                    </div>


                    <div class="panel panel-default" data-title="billing">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <span data-id="panel-heading-text" style="display: block">{{ __('2') }}. {{ __('Billing Address') }}</span>
                                <a data-id="panel-heading-link" style="display: none" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">{{ __('2') }}. {{ __('Billing Address') }}</a>
                            </h3>
                        </div>
                        <div id="collapseTwo" class="panel-collapse collapse">
                            <div class="panel-body">
                                {!! BsForm::open(['route' => ['checkout.step2.post',Request::route('key')], 'model' => Session::get(Request::route('key'))]) !!}
                                {!! BsForm::radios('billing_address', null, ['as_shipping' => __('Same as shipping address'), 'different' => __('Use a different billing address')], old('billing_address')?old('billing_address'):'as_shipping', false, ['onchange'=> 'javascript:billingAddressChanged(event, this)']) !!}
                                @php
                                    $session = Session::get(Request::route('key'));
                                @endphp
                                <div id="billing-address" @if(!isset($session['billing_address'])  || $session['billing_address']=='as_shipping') hidden @endif>

                                    @if($billingAddresses)
                                        @php
         // below loop removes <br/> tags form address and place comma in place, due to formatted address in Address Model
                                         $addrCorrection = $billingAddresses->pluck('formatted_address', 'id')->toArray();
                                          foreach ($addrCorrection as $key => $correction)
                                          {
                                              $addrCorrection[$key] =   str_replace('<br/>', ',', $correction);
                                          }

                                        @endphp
                                        {!! BsForm::select('id', __('Stored Addresses'), $addrCorrection, \Auth::user()->default_billing_address?\Auth::user()->default_billing_address->id:NULL, ['id' => 'user-billing-addresses', 'onchange' => 'javascript:onAddressChange2(event, this)', 'placeholder' => 'New Address']) !!}
                                    @endif

                                        {!! BsForm::text('billingAddress[name]', ['html' => __('Name').' <span class="required text-danger">*</span>'], null, ['id' => 'billing_name', 'required' => 'required']) !!}

                                        {!! BsForm::text('billingAddress[phone]', ['html' => __('Phone Number').' <span class="required text-danger">*</span>'], null, ['id' => 'billing_phone', 'required' => 'required']) !!}

                                    {!! BsForm::text('billingAddress[address1]', ['html' => __('Address Line1').' <span class="required text-danger">*</span>'], null, ['id' => 'billing_address1', 'required' => 'required']) !!}

                                    {!! BsForm::text('billingAddress[address2]', __('Address Line2'), null, ['id' => 'billing_address2']) !!}
                                        {!! BsForm::select('billingAddress[country_code]', ['html' => __('Country').' <span class="required text-danger">*</span>'], $countries->pluck('title', 'country_code'), null, ['id' => 'billing_country_code', 'placeholder' => __('Country'), 'required' => 'required', 'onchange' => 'countryChange(this, \'#billing_state_select\', \'#billing_state_textbox\')']) !!}

                                        <div id="billing_state_select" style="display: none;">
                                            {!! BsForm::select('billingAddress[state_india]', ['html' => __('State').' <span class="required text-danger">*</span>'], \Czone\Core\Countries\Models\State::pluck('state_name', 'state_name'), [], ['id' => 'billing_state_india', 'onchange' => 'javascript:onBillingCityChange()', 'required'=>'required']) !!}
                                        </div>

                                        <div id="billing_state_textbox">
                                            {!! BsForm::text('billingAddress[state]', ['html' => __('State').' <span class="required text-danger">*</span>'], null, ['required' => 'required', 'id' => 'billing_state']) !!}
                                        </div>


                                        {!! BsForm::text('billingAddress[city]', ['html' => __('City').' <span class="required text-danger">*</span>'], null, ['id' => 'billing_city', 'required' => 'required']) !!}

                                    {!! BsForm::text('billingAddress[zip]', ['html' => __('Zip').' <span class="required text-danger">*</span>'], null, ['id' => 'billing_zip', 'required' => 'required']) !!}

                                </div>
                                {!! BsForm::submit(__('Next'), ['class' => 'next_section']) !!}
                                {!! BsForm::close() !!}
                            </div>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <span data-id="panel-heading-text" style="display: block">{{ __('3') }}. {{ __('Payment Method') }}</span>
                                <a data-id="panel-heading-link" style="display: none" data-toggle="collapse" data-parent="#accordion" href="#collapseThree">{{ __('3') }}. {{ __('Payment Method') }}</a>
                            </h3>
                        </div>
                        <div id="collapseThree" class="panel-collapse collapse">
                            <div class="panel-body">
                                {!! BsForm::open(['route' => ['checkout.step3.post',Request::route('key')], 'model' => Session::get(Request::route('key')), 'onSubmit' => 'return reviewCart(this)']) !!}
                                @if($paymentMethods)
                                    {!! BsForm::radios('payment_method_id', null, $paymentMethods->pluck('title', 'id'), NULL, true, ['required' => 'required']) !!}
                                @endif

                                {!! BsForm::textarea('notes', __('Special instructions for seller'), null, ['rows' => 5]) !!}

                                <a class="pull-right" target="_blank" href="{{url('disclaimer')}}">{{ __('Disclaimer') }}</a>
                                <button class="btn btn-submit" type="submit">{{ __('Place Order') }} <i class="fa fa-spinner fa-spin hidden"></i></button>
                                {!! BsForm::close() !!}
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-md-12">
                <h4>Review</h4>
                {!! block(\Czone\ECommerce\Cart\Controllers\CartController::class, 'compactCart') !!}
            </div>


        </div>

    </div>

@endsection

@push('style')
    <style>
        .accordion .panel-default > .panel-heading + .panel-collapse > .panel-body {
            margin:0;
        }

        .panel-title{
            margin-left: 0;
        }

        .panel-title > a.collapsed{
            color: #1b6d85;
        }

        .panel-title > a{
            font-size: 18px;
        }
    </style>
@endpush

@push('script')
<script>

    function reviewCart(form) {
        console.log($(form).find(':submit i'))
        $(form).find(':submit i').toggleClass('hidden')
        $(form).find(':submit').prop('disabled', true)
        $.post('{{route('checkout.beforePayment', ['key' => Request::route('key')])}}', $(form).serialize())
                .done(function(data){
                    form.submit();
                    $(form).find(':submit i').toggleClass('hidden')
                    $(form).find(':submit').prop('disabled', false)
                }).fail(function(err){
                    if(err.status==422)
                    {
                        resp = JSON.parse(err.responseText)
                        $('#review-cart-msg').html(resp.errors.review_cart[0]);
                        Vue.EventBus.$emit('cart_changed', resp.errors.cart[0]);
                        vm.cart = resp.errors.cart[0]
                    }
            $(form).find(':submit i').toggleClass('hidden')
            $(form).find(':submit').prop('disabled', false)
        })

        return false;
    }

    $(function () {

        $('.next_section').click(function(e){
            form = $(this).closest('form')
            billingCountry = form.find('[name="billingAddress[country_code]"]').val()
            shippingCountry = form.find('[name="shippingAddress[country_code]"]').val()

            if(billingCountry=="IN")
            {
                form.find('[name="billingAddress[state]"]').val(form.find('[name="billingAddress[state_india]"]').val())
            }

            if(shippingCountry=="IN")
            {
                form.find('[name="shippingAddress[state]"]').val(form.find('[name="shippingAddress[state_india]"]').val())
            }
        })


        $('.panel:not(:last) form').submit(function (evt) {

            var _this = $(this);

            $('.form-error').hide()

            $.post($(this).attr('action'), $(this).serialize())
                    .done(function (data) {

                        if(data.cart)
                        {
                            // update side cart bar in single checkout process, updates tax as well
                           Vue.EventBus.$emit('updateCart', data.cart);
                        }

                        var panel = _this.closest('.panel');
                        panel.find('[data-id=panel-heading-text]').hide();
                        panel.find('[data-id=panel-heading-link]').show();
                        _this.closest('.collapse').collapse('hide');
                        panel.next().find('.collapse').collapse('show');
                        if(panel.next().data('title') == 'billing'){
                            if($('input[name=billing_address]').val() == 'as_shipping'){
                                copyAddress();
                            }

                        }
                        $('html, body').animate({scrollTop: 0}, 300);
                    })
                    .fail(function (error) {

                        if(error.status==422)
                        {
                            var msg = ''
                            resp = JSON.parse(error.responseText)

                            for(var i in resp.errors)
                            {
                                for(var n in resp.errors[i]){
                                    msg +=  '<span class="help-block form-error req">'+resp.errors[i][n]+'</span>'
                                }
                               var name = i.split('.')
                                if(Array.isArray(name) && name.length==2)
                                {
                                    _this.find('[name="'+name[0]+'['+name[1]+']"]').after(msg)
                                }

                            }

                        }
                        toastr.error('An error occurred, Please try again');
                    })
            evt.preventDefault();
        })

        $("*[data-id=panel-heading-link]").click(function () {
            var panels = $(this).closest('.panel').siblings();
            panels.find('.collapse.in').each(function () {
                $(this).collapse('hide');
            })
        })

    })

    function countryChange(ele, select, textbox) {

        if(ele.value=='IN'){
            $(select).show()
            $(textbox).hide()
        }else{
            $(select).hide()
            $(textbox).show()
        }
    }



    function billingAddressChanged(event, ele){
        if(ele.value=='different')
        {
            $('#billing-address').attr('hidden', false)
        }else{
            $('#billing-address').attr('hidden', true)
            //$('#user-billing-addresses').val($('#user-shipping-addresses').val()).trigger('onchange')
            copyAddress()
        }
    }

    var fields = ['name', 'phone', 'address1', 'address2', 'city', 'state', 'state_india', 'country_code', 'zip'];

    function copyAddress()
    {
        _.each(fields, function (item) {
            $('#billing_'+item).val($('#shipping_'+item).val());
        })

        countryChange(document.getElementById('billing_country_code'), '#billing_state_select', '#billing_state_textbox')
    }

    var addresses = @json($addresses)

    $(function(){
          if({{isset(\Auth::user()->default_shipping_address)?\Auth::user()->default_shipping_address->id:0}})
          {
              $('#user-shipping-addresses').trigger('onchange');
              //console.log('event triggered shipping')
          }

          if({{isset(\Auth::user()->default_billing_address)?\Auth::user()->default_billing_address->id:0}})
          {
              $('#user-billing-addresses').trigger('onchange');
              //console.log('event triggered billing')
          }
    })


    function onAddressChange(event, ele)
    {

        var addr = addresses[$(ele).val()];

        _.each(fields, function (item) {
            $('#shipping_'+item).val(addr?addr[item]:'');
        })

        if(addr && addr['country_code']=="IN")
        {
            $('#shipping_state_india').val(addr?addr['state']:'');
        }

        countryChange(document.getElementById('shipping_country_code'), '#shipping_state_select', '#shipping_state_textbox');
    }

    function onAddressChange2(event, ele)
    {

        var addr = addresses[$(ele).val()];

        _.each(fields, function (item) {
            $('#billing_'+item).val(addr?addr[item]:'');
        })

        if(addr && addr['country_code']=="IN")
        {
            $('#billing_state_india').val(addr?addr['state']:'');
        }

        countryChange(document.getElementById('billing_country_code'), '#billing_state_select', '#billing_state_textbox')
    }

    function onShippingCityChange(){
        $('#shipping_city').val('');
    }
    function onBillingCityChange(){
        $('#billing_city').val('');
    }

    //# sourceURL=onepage.js
</script>
@endpush