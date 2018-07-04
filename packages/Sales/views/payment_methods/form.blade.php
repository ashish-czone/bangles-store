@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} Payment Method</h3>

                {!! BsForm::open(['url' => isset($model)?'/admin/sales/payment_methods/update/'.$model->id:'/admin/sales/payment_methods/save',
                'model' => isset($model)?$model:null,
                'method'=> 'POST'

                ]) !!}

                {!! BsForm::text('title') !!}
                {!! BsForm::select('status', 'Status', $statusOptions) !!}
                {!! BsForm::checkbox('process_payment') !!}
                {!! BsForm::fileupload('image', 'Image', isset($model)?$model->image:NULL,
                                    ['id' => 'payment-methods'],
                                    route('media.upload', [
                                            'guard' => config('auth.defaults.guard'),
                                            'uploadable_type' => app(\Czone\Sales\Models\PaymentMethod::class)->getTable(),
                                            'uploadable_id' => isset($model)?$model->id:NULL
                                            ]),
                                    url(config('auth.defaults.guard').'/media/media/delete'),
                                    ['media_type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE])
                !!}

            {!! BsForm::checkboxes('paymentMethodProcessors[][processor]', 'Payment Gateways', array_combine(array_keys(\Czone\Sales\PaymentGatewayCollection::getGateways()), array_keys(\Czone\Sales\PaymentGatewayCollection::getGateways())), isset($model)?$model->paymentMethodProcessors->pluck('processor')->toArray():NULL) !!}

                {!! BsForm::submit('Submit') !!}
                {!! BsForm::close() !!}
        </div>
    </div>
@endsection