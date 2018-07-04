@if(isset($shipments) && !$shipments->isEmpty() && isset($title))

    @if($shipments instanceof \Illuminate\Database\Eloquent\Collection)
        <div id="shipment_details">
            <h4>{!! $title !!}</h4>
            @foreach($shipments as $shipment)
                {!! BsForm::open(['url' => '/admin/shipments/shipments/update/'.$shipment->id,
                                                     'method' => 'POST',]) !!}
                <div id="shipment-{{$shipment->id}}">
                    <strong>Shipment: # {{$shipment->id}}</strong>
                    <br/>
                    <strong>Status: <span class="label {{$shipment->status==\Czone\Shipments\Models\Shipment::STATUS_SHIPMENT_DELIVERED?'label-success':''}}
                                 {{$shipment->status==\Czone\Shipments\Models\Shipment::STATUS_SHIPMENT_CANCELED?'label-danger':''}} {{$shipment->status==\Czone\Shipments\Models\Shipment::STATUS_SHIPMENT_CANCELED?'label-info':''}}">{{$shipment->status}}</span></strong>


                    <div >
                        <div class="display">
                            <div class="col-md-6">
                                {!! BsForm::staticField('tracking_number' ,'Tracking number', $shipment->tracking_number) !!}
                            </div>
                            <div class="col-md-6">
                                {!! BsForm::staticField('carrier' ,'Shipping carrier', $shipment->carrier) !!}
                            </div>
                        </div>
                        <div class="edit d-none">
                            <div class="col-md-6">
                                {!! BsForm::text('tracking_number', 'Tracking number', $shipment->tracking_number, ['id' => 'tracking_number_'.$shipment->id]) !!}
                            </div>
                            <div class="col-md-6">
                                {!! BsForm::text('carrier', 'Shipping carrier', $shipment->carrier, ['id' => 'carrier_'.$shipment->id]) !!}
                            </div>
                        </div>
                    </div>

                    <div>
                        <strong>Items</strong>
                        @foreach($shipment->shipmentItems as $shipmentItem)
                            <p>{{$shipmentItem->quantity}} x {{$shipmentItem->item->title}} {{$shipmentItem->item->sku}}</p>
                        @endforeach


                        {!! BsForm::checkbox('send_notification', 'Notification email sent to customer', 1, $shipment->send_notification, ['disabled'   => true]) !!}

                    </div>
                    @if($shipment->status==\Czone\Shipments\Models\Shipment::STATUS_SHIPMENT_PLACED)
                        <div class="actions">
                        <button onclick="editShipment({{$shipment->id}})" class="display btn btn-default" type="button">Edit tracking</button>
                        <button onclick="editShipment({{$shipment->id}})" class="edit d-none btn btn-primary" type="submit">Submit</button>
                        <button onclick="editShipment({{$shipment->id}})" class="edit d-none btn btn-default" type="button">Cancel</button>

                        <a href="{{url('/admin/shipments/shipments/updateStatus/'.$shipment->id.'?status='.\Czone\Shipments\Models\Shipment::STATUS_SHIPMENT_CANCELED)}}" class="display btn btn-default">Cancel fulfillment</a>

                        <a class="display btn btn-primary" href="{{url('/admin/shipments/shipments/updateStatus/'.$shipment->id.'?status='.\Czone\Shipments\Models\Shipment::STATUS_SHIPMENT_DELIVERED)}}">Mark as delivered</a>

                    </div>
                    @endif
                </div>
                {!! BsForm::close() !!}
                <hr/>
            @endforeach
        </div>
    @else
        <div class="row">
            <h3>Shipments: Invalid Data</h3>
            Shipments should be instance of collection and a relation of Shipments Model
        </div>
    @endif

@endif

@push('script')
<script>
function editShipment(id) {
    let ele = $('#shipment-'+id);
    ele.find('.display').toggleClass('d-none');
    ele.find('.edit').toggleClass('d-none');
}
</script>
@endpush