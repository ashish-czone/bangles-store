@extends('layouts.app')
@section('content')

<div class="panel panel-default">
    <div class="panel-body">


        <h1>{{!isset($model)?'Add':'Duplicate'}} Order</h1>
        <hr/>
        {!! BsForm::open(['url' => '/admin/sales/orders/save', 'method' => 'POST', 'model' => (isset($model) && !\Request::old())?$model:null]) !!}
        <div id="products">


            <div>
                <div class="form-group
                    @if($errors->has('items'))
                        has-error
                    @endif">
                    <label class="control-label">Select Products</label>
                    <input type="text" class="autocomplete form-control" data-source="{{url('/admin/catalog/products/suggestions')}}" data-response="renderProducts" placeholder="product title..."/>

                    <div class="help-block">@{{selectedItems.length}} Selected Products</div>
                    @if($errors->has('items'))
                    <span class="help-block">Please select atleast one product</span>
                    @endif
                </div>
                <table class="table table-responsive table-striped">
                    <tbody>
                    <tr v-for="(item, index) in selectedItems">
                        <td>
                            <img class="img-responsive" :src="item.image? item.image.file_thumbnails['SMALL']: ''"/>
                        </td>
                        <td>
                            <div class="text-capitalize">@{{item.orderable.title}}</div>
                            <div class="text-muted">sku: @{{item.orderable.sku}}</div>
                        </td>
                        <td>
                            <div class="pull-left text-capitalize">{{config('catalog.currency_symbol')}} @{{item.price}}</div>
                        </td>
                        <td>
                            <span class="text-muted">x</span>
                        </td>
                        <td>
                            <input class="form-control" type="hidden" :name="'items['+index+'][orderable][title]'" :value="item.orderable.title"/>
                            <input class="form-control" type="hidden" :name="'items['+index+'][orderable][sku]'" :value="item.orderable.sku"/>
                            <input class="form-control" type="hidden" :name="'items['+index+'][orderable][price]'" :value="item.orderable.price"/>
                            <input class="form-control" type="text" :name="'items['+index+'][quantity]'" :value="item.quantity"/>
                            <input class="form-control" type="hidden" :name="'items['+index+'][orderable_id]'" :value="item.orderable_id"/>
                            <input class="form-control" type="hidden" :name="'items['+index+'][orderable_type]'" :value="item.orderable_type"/>
                        </td>
                        <td>
                            <i class="fa fa-trash" v-on:click="removeSelectedItem(index)"></i>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <hr/>
            {!! BsForm::text('customer_email', 'Customer', null, ['class' => "autocomplete form-control", 'data-source' => url('/admin/customers/customers/suggestions'), 'data-render-item' => "renderUser", 'placeholder' => "customer"]) !!}
            {!! BsForm::select('payment_method_id', 'Payment Method', $paymentMethods, null, ['placeholder' => 'Payment Method']) !!}
            <div :class="showSuggestions?'ui-modal-wrapper':'d-none'">
                <div class="ui-modal-background"></div>
                <div class="ui-modal-contents">
                    <div class="ui-modal">
                        <div class="ui-modal-header">
                            <div class="ui-modal-header-title">Select Products</div>
                            <div><a class="fa fa-close" href="javascript:void(0)" v-on:click="showSuggestions=false"></a></div>
                        </div>
                        <div class="ui-modal-body">
                            <div v-for="(item, index) in suggestions">
                                <div class="clearfix">
                                    <div class="pull-left" style="width: 30px">
                                        <img class="img-responsive" :src="item.image? item.image.file_thumbnails['SMALL']: ''"/>
                                    </div>
                                    <div class="pull-left text-capitalize checkbox">
                                        <label>
                                            <input type="checkbox" v-if="item.variants.length==0" v-model="item.checked" value="1" v-on:change="updateSelectedSuggestions(item)"/>
                                            @{{item.title}}
                                        </label>
                                    </div>
                                </div>
                                <template v-for="(variant, idx) in item.variants">
                                    <div class="clearfix form-inline" style="padding-left: 50px">
                                        <div class="pull-left" style="width: 30px">
                                            <img class="img-responsive" :src="item.image? item.image.file_thumbnails['SMALL']: ''"/>
                                        </div>
                                        <div class="pull-left text-capitalize checkbox-inline">
                                            <label>
                                                <input type="checkbox" v-model="variant.checked" :value="1" v-on:change="updateSelectedSuggestions(variant)"/>
                                                @{{variant.title}}
                                            </label>
                                        </div>

                                    </div>
                                </template>
                            </div>
                        </div>
                        <div class="ui-modal-footer">
                            <button class="btn btn-default" type="button" v-on:click="showSuggestions=false">Cancel</button>
                            <button class="btn btn-primary" type="button" v-on:click="updateSelected();showSuggestions=false;">Add to Order</button>
                        </div>

                    </div>
                </div>
            </div>

            <hr/>
            <div class="row">
                <div class="col-md-6">
                    <h3>Shipping Address</h3>
                    {!! BsForm::checkbox('', null, null, null, ['class'=>'invisible']) !!}
                {!! BsForm::text('shippingAddress[address1]', 'Address1', null, ['v-model' => 'address.address1']) !!}
                {!! BsForm::text('shippingAddress[address2]', 'Address2', null, ['v-model' => 'address.address2']) !!}
                {!! BsForm::text('shippingAddress[city]', 'City', null, ['v-model' => 'address.city']) !!}
                {!! BsForm::text('shippingAddress[state]', 'State', null, ['v-model' => 'address.state']) !!}
                {!! BsForm::select('shippingAddress[country_code]', 'Country', $countries, null, ['placeholder' => 'Country', 'v-model' => 'address.country_code']) !!}
                {!! BsForm::text('shippingAddress[zip]', 'Zip', null, ['v-model' => 'address.zip']) !!}
                </div>
                <div class="col-md-6">
                    <h3>Billing Address</h3>
                    {!! BsForm::radios('billing_address', null, [0 => 'Different', 1 => 'Same as shipping'], null, true, ['v-model' => 'address_billing', 'v-on:change' => 'onBillingAddressCheckboxChanged()']) !!}
                    {!! BsForm::text('billingAddress[address1]', 'Address1', null, ['v-model' => "billingAddress.address1", ':disabled' => 'address_billing==1']) !!}
                    {!! BsForm::text('billingAddress[address2]', 'Address2', null, ['v-model' => "billingAddress.address2", ':disabled' => 'address_billing==1']) !!}
                    {!! BsForm::text('billingAddress[city]', 'City', null, ['v-model' => "billingAddress.city", ':disabled' => 'address_billing==1']) !!}
                    {!! BsForm::text('billingAddress[state]', 'State', null, ['v-model' => "billingAddress.state", ':disabled' => 'address_billing==1']) !!}
                    {!! BsForm::select('billingAddress[country_code]', 'Country', $countries, null, ['placeholder' => 'Country', 'v-model' => "billingAddress.country_code", ':disabled' => 'address_billing==1']) !!}
                    {!! BsForm::text('billingAddress[zip]', 'Zip', null, ['v-model' => "billingAddress.zip", ':disabled' => 'address_billing==1']) !!}
                </div>
            </div>
        </div>
        {!! BsForm::submit('Submit')  !!}
        {!! BsForm::close() !!}

    </div>
</div>
@endsection
@push('script')
<script>
    let vueProducts = new Vue({
        el:'#products',
        data:{
            suggestions: [],
            selectedItems:@json(\Request::old('items', isset($model)?$model->items:[])),
            selectedSuggestions:[],
            showSuggestions: false,
            address: @json(\Request::old('shippingAddress', isset($model)?$model->shippingAddress:(object)[])),
            address_billing: {{\Request::old('billing_address', isset($model)?$model->address_billing:1)}},
            billingAddress: @json(\Request::old('billingAddress', isset($model)?$model->billingAddress:(object)[]))
        },
        mounted:function () {
            this.setBillingAddress();
        },
        methods: {
            onBillingAddressCheckboxChanged: function () {
                this.setBillingAddress();
            },
            setBillingAddress: function () {
                if(this.address_billing == 0){
                    this.billingAddress=Object.assign({}, this.address, this.billingAddress);
                }else{
                    this.billingAddress=this.address;
                }
            },
            updateSelectedSuggestions: function (item) {
                if(item.checked){
                    this.selectedSuggestions.push(item);
                }else{
                    let _this = this;
                    _.each(this.selectedSuggestions, function (selectedItem, index) {
                        if(item.id === selectedItem.id){
                            _this.selectedSuggestions.splice(index, 1);
                        }
                    })
                }

            },
            updateSelected: function () {
                //console.log(item);
                let _this = this;
                _.each(this.selectedSuggestions, function (item) {
                    _this.selectedItems.push({
                        orderable:item,
                        quantity:1,
                        orderable_id: item.id,
                        orderable_type:item.variants?'products':'product_variants',
                        price: item.price
                    });
                })
                this.selectedSuggestions = [];
            },
            removeSelectedItem: function (index) {
                this.selectedItems.splice(index, 1);
            }
        }
    });


    function renderProducts(event, ui) {
        vueProducts.suggestions = ui.content;
        vueProducts.showSuggestions = ui.content.length > 0;
    }

    function renderUser(ul, item) {
        return $('<li>')
            .append(`
                <div>${item.name}</div>
                <div class="help-block">${item.email}</div>
            `)
            .appendTo(ul)
    }

</script>
@endpush