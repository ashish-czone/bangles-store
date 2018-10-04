@extends('layouts.app', [])
@section('title')
    {{ __('Addresses') }}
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
                           'title' => __('Create Account'),
                           'href'  =>  '#'
                       ]
               ]) !!}

            <section class="content">
                <div class="container">
                    <div class="row">
                        <div id="page-header" class="col-md-24">
                            <h1 id="page-title">{{ __('MANAGE ADDRESS') }}</h1>
                        </div>
                        <div id="col-main" class="address-page manage-address clearfix">
                            <div class="clearfix">
                                <div id="address_tables">
                                    <div id="add_address" class="clearfix col-md-12" style="display:none">
                                        <div class="customer_address edit_address">

                                                {!! BsForm::open(['route' => 'customers.post.addresses',
                                                    'onsubmit'  =>  'return validate(this)',
                                                    'id'        =>  'address_form_new'
                                                ]) !!}
                                                <input type="hidden" name="_token" value="{{csrf_token()}}">
                                                <input type="hidden" name="form_type" value="new_record">

                                                <ul class="row list-unstyled customer_address_table">

                                                    <li class="col-md-24">
                                                        <label class="control-label" for="address_address1_new">{{ __('Type') }}</label>
                                                        <select id="address_type_new" class="form-control" name="address[address_type]">
                                                         <option value="">{{ __('Choose Type') }}</option>
                                                            @foreach(\Czone\Sales\Models\OrderAddress::getAddressTypeOptions() as $key=>$option)
                                                                <option @if(old('address.address_type')==$key) selected @endif value="{{$key}}">{{$option}}</option>
                                                            @endforeach
                                                         </select>
                                                        {!! BsForm::getFieldError('address.address_type') !!}
                                                    </li>

                                                    <li class="col-md-24">
                                                        <label class="control-label" for="address_address1_new">{{ __('Name') }}</label>
                                                        <input type="text" id="address_phone_new" class="form-control" name="address[name]" value="{{old('address.name')}}">
                                                        {!! BsForm::getFieldError('address.name') !!}
                                                    </li>

                                                    <li class="col-md-24">
                                                        <label class="control-label" for="address_address1_new">{{ __('Phone') }}</label>
                                                        <input type="text" id="address_phone_new" class="form-control" name="address[phone]" value="{{old('address.phone')}}">
                                                        {!! BsForm::getFieldError('address.phone') !!}
                                                    </li>

                                                    <li class="col-md-24">
                                                        <label class="control-label" for="address_address1_new">{{ __('Address1') }}</label>
                                                        <input type="text" id="address_address1_new" class="form-control" name="address[address1]" value="{{old('address.address1')}}">
                                                        {!! BsForm::getFieldError('address.address1') !!}
                                                    </li>
                                                    <li class="clearfix"></li>
                                                    <li class="col-md-24">
                                                        <label class="control-label" for="address_address2_new">{{ __('Address2') }}</label>
                                                        <input type="text" id="address_address2_new" class="form-control" name="address[address2]" value="{{old('address.address2')}}">
                                                        {!! BsForm::getFieldError('address.address2') !!}
                                                    </li>
                                                    <li class="clearfix"></li>

                                                    <li class="col-md-12">
                                                        <label class="control-label" for="address_country_new">{{ __('Country') }}</label>
                                                        <select id="address_country_new" class="form-control" name="address[country_code]" data-default="" onchange="countryChange(this, '#address_state_india', '#address_state')">
                                                            <option value="">-- {{ __('Please Select') }} --</option>
                                                            @foreach($countries as $key=>$country)
                                                                <option @if($key==old('address.country_code')) selected @endif value="{{$key}}">{{$country}}</option>
                                                            @endforeach
                                                        </select>
                                                        {!! BsForm::getFieldError('address.country_code') !!}
                                                    </li>

                                                    <li class="clearfix"></li>
                                                    <li class="col-md-12">
                                                        <label class="control-label" for="address_state">{{ __('State') }}</label>
                                                        <input @if(old('address.country_code')=='IN') style="display: none" @endif type="text" id="address_state" class="form-control" name="address[state]" value="{{old('address.state')}}">
                                                        <select name="address[state_india]" id="address_state_india" class="form-control" @if(!old('address.country_code') || old('address.country_code')!='IN') style="display: none" @endif>
                                                            <option>-- {{ __('Please Select') }} --</option>
                                                            @foreach($states as $key=>$state)
                                                                <option value="{{$key}}" @if(old('address.state')==$key) selected @endif>{{$state}}</option>
                                                            @endforeach
                                                        </select>
                                                        {!! BsForm::getFieldError('address.state') !!}
                                                    </li>
                                                    <li class="clearfix"></li>

                                                    <li class="col-md-12">
                                                        <label class="control-label" for="address_city_new">{{ __('City') }}</label>
                                                        <input type="text" id="address_city_new" class="form-control" name="address[city]" value="{{old('address.city')}}">
                                                        {!! BsForm::getFieldError('address.city') !!}
                                                    </li>
                                                    <li class="clearfix"></li>

                                                    <li class="col-md-12">
                                                        <label class="control-label" for="address_zip_new">{{ __('Zip') }}</label>
                                                        <input type="text" id="address_zip_new" class="form-control" name="address[zip]" value="{{old('address.zip')}}">
                                                        {!! BsForm::getFieldError('address.zip') !!}
                                                    </li>
                                                    <li class="clearfix"></li>
                                                    <li class="col-md-12 set_default">
                                                        <input type="checkbox" id="address_default_address_new" name="address[default]" @if(old('address.default')) checked @endif value="1"> {{ __('Set as Default Address') }}?
                                                    </li>
                                                </ul>
                                                <div class="last clearfix">
                                                    <button class="btn btn-2 mright-7" type="submit">{{ __('Add Address') }}</button>
                                                    <button class="btn btn-3" type="button" onclick="HTML.CustomerAddress.toggleNewForm();return false">{{ __('Cancel') }}</button>
                                                </div>
                                            {!! BsForm::close() !!}
                                        </div>
                                    </div>
                                    <div class="clearfix">
                                        <div class="col-md-12 first">
                                            <div id="parent_address_226447297" class="address_table">

                                                @foreach($user->addresses as $key=>$address)

                                                <div id="edit_address_{{$address->id}}" class="customer_address edit_address" style="display:none">

                                                        {!! BsForm::open(['route' => 'customers.post.addresses',
                                                         'id' => 'address_form_'.$address->id,
                                                         'onsubmit' => 'return validate(this)',
                                                         'model' => collect(['address' => $address])
                                                          ]) !!}


                                                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                                                        <input type="hidden" name="address[{{$address->getKeyName()}}]" value="{{$address->id}}">
                                                        <ul class="row list-unstyled customer_address_table">

                                                            <li class="col-md-24">
                                                                <label class="control-label" for="address_address1_{{$address->id}}">{{ __('Type') }}</label>
                                                                <select id="address_type_{{$address->id}}" class="form-control" name="address[address_type]">
                                                                    <option value="">{{ __('Choose Type') }}</option>
                                                                    @foreach(\Czone\Sales\Models\OrderAddress::getAddressTypeOptions() as $key=>$option)
                                                                        <option @if(old('address.address_type')==$key || $address->address_type==$key) selected @endif value="{{$key}}">{{$option}}</option>
                                                                    @endforeach
                                                                </select>
                                                                {!! BsForm::getFieldError('address.address_type') !!}
                                                            </li>

                                                            <li class="col-md-24">
                                                                <label class="control-label" for="address_name_{{$address->id}}">{{ __('Name') }}</label>
                                                                <input type="text" id="address_name_{{$address->id}}" class="form-control" name="address[name]" value="{{BsForm::getValueAttribute('address[name]')}}">
                                                                {!! BsForm::getFieldError('address.name') !!}
                                                            </li>

                                                            <li class="col-md-24">
                                                                <label class="control-label" for="address_phone_{{$address->id}}">{{ __('Phone') }}</label>
                                                                <input type="text" id="address_phone_{{$address->id}}" class="form-control" name="address[phone]" value="{{BsForm::getValueAttribute('address[phone]')}}">
                                                                {!! BsForm::getFieldError('address.phone') !!}
                                                            </li>

                                                            <li class="col-md-24">
                                                                <label class="control-label" for="address_address1_{{$address->id}}">{{ __('Address1') }}</label>
                                                                <input type="text" id="address_address1_{{$address->id}}" class="form-control" name="address[address1]" value="{{BsForm::getValueAttribute('address[address1]')}}">

                                                                {!! BsForm::getFieldError('address.address1') !!}
                                                            </li>
                                                            <li class="clearfix"></li>
                                                            <li class="col-md-24">
                                                                <label class="control-label" for="address_address2_{{$address->id}}">{{ __('Address2') }}</label>
                                                                <input type="text" id="address_address2_{{$address->id}}" class="form-control" name="address[address2]" value="{{BsForm::getValueAttribute('address[address2]')}}">
                                                                {!! BsForm::getFieldError('address.address2') !!}
                                                            </li>
                                                            <li class="clearfix"></li>
                                                            <li class="col-md-12">
                                                                <label class="control-label" for="address_country_{{$address->id}}">{{ __('Country') }}</label>
                                                                <select id="address_country_{{$address->id}}" class="form-control" name="address[country_code]" onchange="countryChange(this, '#address_state_india_{{$address->id}}', '#address_state_{{$address->id}}')">
                                                                    <option value="">-- {{ __('Please Select') }} --</option>
                                                                    @foreach($countries as $key=>$country)
                                                                        <option @if(BsForm::getValueAttribute('address[country_code]')==$key) selected @endif  value="{{$key}}">{{$country}}</option>
                                                                    @endforeach
                                                                </select>
                                                                {!! BsForm::getFieldError('address.country_code') !!}
                                                            </li>

                                                            <li class="clearfix"></li>
                                                            <li class="col-md-12">
                                                                <label class="control-label" for="address_state_{{$address->id}}">{{ __('State') }}</label>
                                                                <input @if(old('address.country_code')=='IN') style="display: none" @endif type="text" id="address_state_{{$address->id}}" class="form-control" name="address[state]" value="{{BsForm::getValueAttribute('address[state]')}}">
                                                                <select name="address[state_india]" class="form-control" id="address_state_india_{{$address->id}}" @if(!old('address.country_code') || old('address.country_code')!='IN') style="display: none" @endif >
                                                                    <option>-- {{ __('Please Select') }} --</option>
                                                                    @foreach($states as $key=>$state)
                                                                        <option value="{{$key}}" @if(BsForm::getValueAttribute('address[state]')==$key) selected @endif>{{$state}}</option>
                                                                    @endforeach
                                                                </select>
                                                                {!! BsForm::getFieldError('address.state') !!}
                                                            </li>
                                                            <li class="clearfix"></li>
                                                            <li class="col-md-12">
                                                                <label class="control-label" for="address_city_{{$address->id}}">{{ __('City') }}</label>
                                                                <input type="text" id="address_city_{{$address->id}}" class="form-control" name="address[city]" value="{{BsForm::getValueAttribute('address[city]')}}">
                                                                {!! BsForm::getFieldError('address.city') !!}
                                                            </li>
                                                            <li class="clearfix"></li>

                                                            <li class="col-md-12">
                                                                <label class="control-label" for="address_zip_{{$address->id}}">{{ __('Zip') }}</label>
                                                                <input type="text" id="address_zip_{{$address->id}}" class="form-control" name="address[zip]" value="{{BsForm::getValueAttribute('address[zip]')}}">
                                                                {!! BsForm::getFieldError('address.zip') !!}
                                                            </li>

                                                            <li class="clearfix"></li>
                                                            <li class="col-md-24 set_default">
                                                                <input type="checkbox" id="address_default_address_226447297" @if(BsForm::getValueAttribute('address[default]')) checked @endif name="address[default]" value="1"> {{ __('Set as Default Address') }}?
                                                            </li>
                                                            <li class="clearfix"></li>
                                                        </ul>
                                                        <div class="last clearfix">
                                                            <button class="btn btn-2 mright-7" type="submit">{{ __('Update Address') }}</button>
                                                            <button class="btn btn-4" type="button" onclick="HTML.CustomerAddress.toggleForm({{$address->id}});return false">{{ __('Cancel') }}</button>
                                                        </div>
                                                        <br>
                                                    {!! BsForm::close() !!}

                                                </div>
                                                <div id="view_address_{{$address->id}}" class="customer_address view_address clearfix">
                                                    <div class="address_info col-md-14">
                                                        <address class="clearfix">
                                                            <div class="info">
                                                                <i class="fa fa-user"></i>
                                                                <span class="address-group">
														<span class="author">{{$user->name}}</span>
														<span class="email">
                                                            @if($user->default_billing_address && $user->default_billing_address->id==$address->id)
                                                                ({{ __('Default Billing Address') }})
                                                            @endif
                                                            @if($user->default_shipping_address && $user->default_shipping_address->id==$address->id)
                                                               ({{ __('Default Shipping Address') }})
                                                            @endif
                                                        </span>
														</span>
                                                            </div>
                                                            <div class="address">
														<span class="address-group">
														<span class="address1">{{$address->address_type?$address->address_type.':':''}} {!! $address->formatted_address !!}</span>
														</span>
                                                            </div>
                                                        </address>
                                                    </div>
                                                    <div id="tool_address_{{$address->id}}" class="address_actions col-md-10">
                                                        <a href="#" onclick="HTML.CustomerAddress.toggleForm({{$address->id}});return false"><i class="fa fa-edit"></i><span>{{ __('Edit') }}</span></a>
                                                        <span class="action_delete">
													<a href="{{route('customers.deleteAddress', ['address_id'=> $address->id])}}" onclick="return HTML.CustomerAddress.destroy({{$address->id}})" title="{{ __('Remove') }}"><i class="fa fa-times"></i><span>{{ __('Delete') }}</span></a>
													</span>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <div id="address_pagination"></div>
                                </div>
                            </div>
                            <div class="clearfix col-md-24">
                                <button id="new-address" class="btn" onclick="HTML.CustomerAddress.toggleNewForm();return false">{{ __('Add New Address') }}</button>
                                <button class="btn" onclick="window.location = '{{route('customers.edit')}}'">{{ __('My Profile') }}</button>
                            </div>
                            <script type="text/javascript">
                                function validate(submittedForm) {
                                    var form = $(submittedForm)
                                    var country = form.find("[name='address[country_code]']").val()

                                    if(country=='IN'){
                                       form.find("[name='address[state]']").val(form.find("[name='address[state_india]']").val())
                                    }

                                }

                                function countryChange(ele, select, textbox) {

                                    if(ele.value=='IN'){
                                        $(select).show()
                                        $(textbox).hide()
                                    }else{
                                        $(select).hide()
                                        $(textbox).show()
                                    }
                                }

                                var HTML = new Object();
                                HTML.CustomerAddress = {
                                    toggleForm: function(id) {
                                        var editEl = document.getElementById('edit_address_'+id);
                                        var toolEl = document.getElementById('tool_address_'+id);
                                        editEl.style.display = editEl.style.display == 'none' ? '' : 'none';
                                        toolEl.style.visibility = toolEl.style.visibility == 'hidden' ? '' : 'hidden';
                                        return false;
                                    },

                                    toggleNewForm: function() {
                                        var el = document.getElementById('add_address');
                                        el.style.display = el.style.display == 'none' ? '' : 'none';
                                        return false;
                                    },

                                    destroy: function(id, confirm_msg) {
                                        if (confirm(confirm_msg || "Are you sure you wish to delete this address?")) {
                                            return true;
                                        }
                                        return false;
                                    }
                                }

                                /* below code is to open the form on which user was working */

                                @if(old('form_type')=='new_record')
                                    HTML.CustomerAddress.toggleNewForm()
                                @endif


                                @if(old('form_type')=='edit_record')
                                    HTML.CustomerAddress.toggleForm('{{old('address.'.app(\Czone\Core\Addresses\Models\Address::class)->getKeyName())}}')
                                @endif
                                //# sourceURL=addresses.js
                            </script>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection