@extends('layouts.app')
@section('content')
<h1 class="text-primary">List: Orders</h1>
@component('crud::elements.search', [
        'url' => '/admin/sales/orders/index',
        'schema' => $schema,
        'keyword'   =>  true
    ])
@endcomponent
@component('crud::elements.table', [
'records' => $data,
'headings'=> ['id', 'created_at', 'customer' => [
    'render' => function($order){
        return $order->customer;
    }], 'status'],

    'actions' => function($record){
    $links = [];

        if(Auth::user()->hasPermission(\Czone\Sales\SalesConstants::PERM_ORDERS_CREATE))
        {
            $links[] = link_to(url('/admin/sales/orders/duplicate/'.$record->id), 'Duplicate', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Sales\SalesConstants::PERM_ORDERS_UPDATE))
        {
            $links[] = link_to(url('/admin/sales/orders/view/'.$record->id), 'View', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Sales\SalesConstants::PERM_ORDERS_DELETE))
        {
            $links[] = link_to(url('/admin/sales/orders/delete/'.$record->id), 'Delete', ['class' => 'btn btn-default delete-link']);
        }
        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Sales\SalesConstants::PERM_ORDERS_CREATE)?link_to(url('/admin/sales/orders/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
@endcomponent
@endsection