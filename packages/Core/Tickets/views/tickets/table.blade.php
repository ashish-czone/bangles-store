@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Tasks</h1>
    @component('crud::elements.search', [
        'url' => '/admin/banners/theme_banners/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> [
    'reason',
    'description'
    ],

    'actions' => function($record){
        $links = [];

        if(Auth::user()->hasPermission(\Czone\Core\Tickets\TicketConstants::PERM_TICKETS_UPDATE))
        {
            $links[] = link_to(url('/admin/tickets/tickets/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Core\Tickets\TicketConstants::PERM_TICKETS_DELETE))
        {
            $links[] = link_to(url('/admin/tickets/tickets/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        $links[] = link_to(url('/admin/comments/comments/add?commentable_id='.$record->id.'&commentable_type='.$record->getTable()), 'comment', ['class' => 'btn btn-default']);


        return $links;
    },

     'addLink' => Auth::user()->hasPermission(\Czone\Core\Tickets\TicketConstants::PERM_TICKETS_CREATE)?link_to(url('/admin/tickets/tickets/add'), 'Add', ['class' => 'btn btn-primary']):''


    ])
    @endcomponent
@endsection