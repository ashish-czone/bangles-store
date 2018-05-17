@extends('layouts.app')
@section('content')

    <div class="panel panel-default">
        <div class="panel-body readonly">

            <h1>Order Fulfillment</h1>
            <a href="{{url('/admin/sales/orders/view/'.$model->id)}}">Go Back</a>
            <hr/>

            <div class="" id="order">
                <h3>Quantity to fulfill</h3>
                {!! BsForm::open([
                                                 'url' => '/admin/sales/orders/updateFulfillment/'.$model->id,
                                                 'method' => 'POST',
                                                 //'model' => (isset($model) && !\Request::old())?$model:null
                                                 ]
                                             ) !!}

                <table id="order-details" class="table table-responsive table-striped">
                    <thead>
                    <tr>
                        <th>Items</th>
                        <th></th>
                        <th>Weight</th>
                        <th>Quantity</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($model->items as $key => $item)
                            <tr>
                                <td>
                                    <div class="aspect-ratio aspect-ratio--square aspect-ratio--square--50">
                                        <img width="150" title="{{$item->orderable->title}}" class="img-responsive" src="{{$item->orderable->image?$item->orderable->image->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_SMALL]:\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}" alt="{{$item->orderable->title}}" />
                                    </div>
                                </td>
                                <td>
                                    <p>
                                        <a href="{{url($item->orderable_type=='products' ?'/admin/catalog/products/edit/'.$item->orderable->id: '/admin/catalog/product_variants/edit/'.$item->orderable->id)}}">{{$item->orderable->title}}</a>
                                    </p>
                                    <p class="">SKU: {{$item->orderable->sku}}</p>

                                </td>
                                <td>
                                    {{$item->orderable->weight}} {{$item->orderable->weight_unit}}
                                </td>
                                <td class="type--right">
                                    {!! BsForm::hidden('shipments[shipmentItems]['.$key.'][item_id]', $item->orderable_id) !!}
                                    {!! BsForm::hidden('shipments[shipmentItems]['.$key.'][item_type]', $item->orderable_type) !!}
                                       {!! BsForm::number('shipments[shipmentItems]['.$key.'][quantity]', 'Quantity', $item->quantity, ['readonly'    =>  true,'max'   =>  $item->quantity, 'min'    =>  0,'suffix' => BsForm::addonText('of '.$item->quantity)]) !!}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <hr/>
                <div id="tracking-details" class="row">
                    <h4>TRACKING INFORMATION (OPTIONAL)123</h4>
                    <div class="col-md-6">
                        {!! BsForm::text('shipments[tracking_number]', 'Tracking number', null) !!}

                        {!! BsForm::submit('Submit') !!}
                    </div>
                    <div class="col-md-6">
                        {!! BsForm::text('shipments[carrier]', 'Shipping carrier', null) !!}
                        {!! BsForm::checkbox('shipments[send_notification]', 'Send notification email to customer', 1, true) !!}
                    </div>

                </div>

                {!! BsForm::close() !!}

                <div class="clearfix"></div>
                <div id="customer-details" class="row">
                    <div class="col-md-6">
                        <h3>Shipping Address</h3>
                        {!! BsForm::checkbox('', null, null, null, ['class'=>'invisible']) !!}
                        {!! BsForm::staticField('shippingAddress[address1]', 'Address1', $model->shippingAddress->address1) !!}
                        {!! BsForm::staticField('shippingAddress[address2]', 'Address2', $model->shippingAddress->address2) !!}
                        {!! BsForm::staticField('shippingAddress[city]', 'City', $model->shippingAddress->city) !!}
                        {!! BsForm::staticField('shippingAddress[state]', 'State', $model->shippingAddress->state) !!}

                        {!! BsForm::staticField('shippingAddress[country_code]', 'Country', $model->shippingAddress->country->title) !!}
                        {!! BsForm::staticField('shippingAddress[zip]', 'Zip', $model->shippingAddress->zip) !!}
                    </div>
                    <div class="col-md-6">
                        <h3>Billing Address</h3>

                        {!! BsForm::staticField('billingAddress[address1]', 'Address1', $model->billingAddress->address1) !!}
                        {!! BsForm::staticField('billingAddress[address2]', 'Address2', $model->billingAddress->address2) !!}
                        {!! BsForm::staticField('billingAddress[city]', 'City', $model->billingAddress->city) !!}

                        {!! BsForm::staticField('billingAddress[state]', 'State', $model->billingAddress->state) !!}

                        {!! BsForm::staticField('billingAddress[country_code]', 'Country', $model->billingAddress->country->title) !!}

                        {!! BsForm::staticField('billingAddress[zip]', 'Zip', $model->billingAddress->zip) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('script')
    <script>
        /*var vue = new Vue({
            el: '#order',
            data: {

            },
            methods:{

            }
        })*/
    </script>
@endpush