@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Payment Methods</h1>
    @component('crud::elements.search', [
        'url' => '/admin/sales/payment_methods/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title',
    'status' => ['render' => function($record){
            return $record->status==\Czone\Sales\Models\PaymentMethod::STATUS_PUBLISHED?'<p>Published</p><p>'.$record->updated_at.'</p>':'<p>Last Modified</p><p>'.$record->updated_at.'</p>';
        }],

        'image'=>['render' => function($record){

            return $record->image?'<img src="'.$record->image->file_thumbnails['SMALL'].'" />':'';
    }]],
    'actions' => function($record){


        $links = [];

        if(Auth::user()->hasPermission(\Czone\Sales\SalesConstants::PERM_PAYMENT_METHODS_UPDATE))
        {
            $links[] = link_to(url('/admin/sales/payment_methods/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Sales\SalesConstants::PERM_PAYMENT_METHODS_DELETE))
        {
            $links[] = link_to(url('/admin/sales/payment_methods/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Sales\SalesConstants::PERM_PAYMENT_METHODS_CREATE)?link_to(url('/admin/sales/payment_methods/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection