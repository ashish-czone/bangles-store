Dear {{$user->name}}, <br/>

We have shipped following items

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
    @foreach($orderShipped->shipment->shipmentItems as $key => $item)
        <tr>
            <td>
                <div class="aspect-ratio aspect-ratio--square aspect-ratio--square--50">
                    <img title="{{$item->item->title}}" class="img-responsive" src="{{$item->item->image?$item->item->image->file_thumbnails['SMALL']:\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}" alt="{{$item->item->title}}" />
                </div>
            </td>
            <td>
                <p>
                    <a href="{{url($item->orderable_type=='products' ?'/admin/catalog/products/edit/'.$item->item->id: '/admin/catalog/product_variants/edit/'.$item->item->id)}}">{{$item->item->title}}</a>
                </p>
                <p class="">SKU: {{$item->item->sku}}</p>

            </td>
            <td>
                {{$item->item->weight}} {{$item->item->weight_unit}}
            </td>
            <td>
                {!! BsForm::staticField('order[shipments][0][shipmentItems]['.$key.'][quantity]', 'Quantity', $item->quantity) !!}
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
<hr/>
<div id="tracking-details">
    <h4>TRACKING INFORMATION</h4>
    <div class="col-md-6">
        {!! BsForm::staticField('order[shipments][0][tracking_number]', 'Tracking number', $orderShipped->shipment->tracking_number) !!}
    </div>
    <div class="col-md-6">
        {!! BsForm::staticField('order[shipments][0][carrier]', 'Shipping carrier', $orderShipped->shipment->carrier) !!}
    </div>

</div>