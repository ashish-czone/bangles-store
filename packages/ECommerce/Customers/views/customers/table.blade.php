@extends('layouts.app')
@section('content')
<h1 class="text-primary">List: Customers</h1>
@component('crud::elements.search', [
        'url' => '/admin/customers/customers/index',
        'schema' => $schema
    ])
@endcomponent
@component('crud::elements.table', [
'records' => $data,
'headings'=> ['id', 'name', 'status', 'created_at', 'email', [
        'render' => function($record){
            return $record->registration->email;
        }], 'last_logged_in' => [
        'render' => function($record){
            return $record->registration->last_logged_in;
        }]],
    'actions' => function($record){

        $links = [];
        if(Auth::user()->hasPermission(\Czone\ECommerce\Customers\CustomersConstants::PERM_CUSTOMERS_UPDATE))
        {
            $links[] = link_to(url('/admin/customers/customers/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\ECommerce\Customers\CustomersConstants::PERM_CUSTOMERS_DELETE))
        {
            $links[] = link_to(url('/admin/customers/customers/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\ECommerce\Customers\CustomersConstants::PERM_CUSTOMERS_CREATE)?link_to(url('/admin/customers/customers/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
@endcomponent
@endsection