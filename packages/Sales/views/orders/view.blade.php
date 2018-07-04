@extends('layouts.app')
@section('content')

    <div class="panel panel-default">
        <div class="panel-body readonly">


            <h1>View Order</h1>
            <hr/>

            <div id="products">
                <p>Status: {{$model->status}}</p>

                @{{updateTotalTax()}}

                <div>
                    @if($action != 'view')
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
                        @else
                        <div class="help-block">@{{selectedItems.length}} Products</div>
                    @endif
                    <table class="table table-responsive table-striped">
                        <tbody>
                        <tr v-for="(item, index) in selectedItems">
                            <td>

                                <img class="img-responsive" :src="item.image? item.image.file_thumbnails['SMALL']: ''"/>
                            </td>
                            <td>
                                <div class="text-capitalize">@{{item.title}}</div>
                                <div class="text-muted">sku: @{{item.sku}}</div>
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
                                <input readonly class="form-control" type="text" :name="'items['+index+'][quantity]'" :value="item.quantity"/>
                                <input class="form-control" type="hidden" :name="'items['+index+'][orderable_id]'" :value="item.orderable_id"/>
                                <input class="form-control" type="hidden" :name="'items['+index+'][orderable_type]'" :value="item.orderable_type"/>
                            </td>
                            <td>

                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <hr/>
                <div v-if="total_tax">
                    <p>Total Tax: @{{ total_tax }}</p>
                    <p>Total: @{{ total_amount }}</p>
                    <p>Total Amount: @{{ total_amount+total_tax }} (including tax)</p>
                </div>
                <hr/>
                @if($action != 'view')
                {!! BsForm::text('customer', 'Customer', null, ['class' => "autocomplete form-control", 'data-source' => url('/admin/users/customers/suggestions'), 'data-render-item' => "renderUser", 'placeholder' => "customer"]) !!}
                @else
                    <div class="form-group">
                        <label>Customer</label>
                        <div><p class="form-control-static">
                            {{$model->customer->name.'<'.$model->customer->email.'>'}} <a href="{{url('/admin/sales/orders/index?user_id='.$model->customer->id)}}">{{$model->customer->orders_count}} orders</a>
                        </p>
                        </div>
                    </div>

                @endif
                @if($action != 'view')
                {!! BsForm::select('payment_method_id', 'Payment Method', $paymentMethods, null, ['placeholder' => 'Payment Method']) !!}
                @else
                    {!! BsForm::staticField('payment_method_id', 'Payment Method', $model->paymentMethod->title) !!}
                @endif

                @if($action=='view')
                    {!! BsForm::staticField('notes', 'Special instructions for seller', $model->notes?$model->notes:'Not Any') !!}
                @endif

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
                    <div class="col-md-12">
                        @if($model->status  ==  \Czone\Sales\Models\Order::STATUS_PLACED)
                            <div>

                                <h4>Payment: </h4>
                                @if($model->payment_status==\Czone\Sales\Models\Order::STATUS_PAYMENT_PENDING)
                                    <a href="{{url('/admin/sales/orders/updatePaymentStatus/'.$model->id.'?payment_status='.\Czone\Sales\Models\Order::STATUS_PAYMENT_PAID)}}" class="btn btn-default">Mark Paid</a>
                                @else
                                    <span>{{$paymentStatus[$model->payment_status]}}</span>
                                @endif
                            </div>
                            <hr/>
                            <div>
                                <h4>Fulfillment: </h4>
                                @if($model->fulfillment_status!=\Czone\Sales\Models\Order::STATUS_FULFILLMENT_FULFILLED && $model->shipments)
                                    <a href="{{url('/admin/sales/orders/viewFulfillment/'.$model->id)}}" class="btn btn-default">Go For Fulfillment</a>
                                    <hr/>
                                @endif

                                @if($model->fulfillment_status!=\Czone\Sales\Models\Order::STATUS_FULFILLMENT_UNFULFILLED && $model->shipments)
                                    {{$fulfillmentStatus[$model->fulfillment_status]}}
                                <hr/>
                                @endif

                            </div>
                        @endif

                        @component('shipments::elements.view_edit', ['title' => 'Details', 'shipments' => $model->shipments])
                        @endcomponent
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h3>Shipping Address</h3>
                        {!! BsForm::checkbox('', null, null, null, ['class'=>'invisible']) !!}
                        {!! BsForm::staticField('shippingAddress[address1]', 'Address1', '@{{address.address1}}') !!}
                        {!! BsForm::staticField('shippingAddress[address2]', 'Address2', '@{{address.address2}}') !!}
                        {!! BsForm::staticField('shippingAddress[city]', 'City', '@{{address.city}}') !!}
                        {!! BsForm::staticField('shippingAddress[state]', 'State', '@{{address.state}}') !!}
                        @if($action == 'view')
                            {!! BsForm::staticField('shippingAddress[country_code]', 'Country', '@{{address.country.title}}') !!}
                        @else
                        {!! BsForm::select('shippingAddress[country_code]', 'Country', $countries, null, ['placeholder' => 'Country', 'v-model' => 'address.country_code']) !!}
                        @endif
                        {!! BsForm::staticField('shippingAddress[zip]', 'Zip', '@{{address.zip}}') !!}
                    </div>
                    <div class="col-md-6">
                        <h3>Billing Address</h3>
                        @if($action != 'view')
                            {!! BsForm::radios('billing_address', null, [0 => 'Different', 1 => 'Same as shipping'], null, true, ['v-model' => 'address_billing', 'v-on:change' => 'onBillingAddressCheckboxChanged()']) !!}
                        @else
                            {!! BsForm::checkbox('', null, null, null, ['class'=>'invisible']) !!}
                        @endif
                        {!! BsForm::staticField('billingAddress[address1]', 'Address1', "@{{billingAddress.address1}}") !!}
                        {!! BsForm::staticField('billingAddress[address2]', 'Address2', "@{{billingAddress.address2}}") !!}
                        {!! BsForm::staticField('billingAddress[city]', 'City', "@{{billingAddress.city}}") !!}

                        {!! BsForm::staticField('billingAddress[state]', 'State', "@{{billingAddress.state}}") !!}
                        @if($action == 'view')
                            {!! BsForm::staticField('billingAddress[country_code]', 'Country', "@{{billingAddress.country.title}}") !!}
                        @else
                            {!! BsForm::select('billingAddress[country_code]', 'Country', $countries, null, ['placeholder' => 'Country', 'v-model' => "billingAddress.country_code", ':disabled' => 'address_billing==1']) !!}
                        @endif

                        {!! BsForm::staticField('billingAddress[zip]', 'Zip', "@{{billingAddress.zip}}") !!}
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection
@push('script')
<script>


    let vueProducts = new Vue({
        el:'#products',
        data:{
            suggestions: [],
            mark_paid:0,
            total_tax: 0.0,
            total_amount: {{isset($model)?$model->total_amount:0}},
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

            updateTotalTax: function(){
                this.total_tax = 0.0
              this.selectedItems.map((item,index)=>{
                  this.total_tax += item.tax_amount
              })
            },
            setPaid: function(){
                this.mark_paid = 1
            },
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
   
 //# sourceUrl=orderview.js
</script>
@endpush
@push('style')
<style>

</style>
@endpush