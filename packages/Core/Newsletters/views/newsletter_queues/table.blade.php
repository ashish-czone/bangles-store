@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Newsletter Queues</h1>
    @component('crud::elements.search', [
        'url' => '/admin/newsletters/newsletter_queues/index',
        'schema' => $schema,
        'keyword' => false
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> [
        'id', 'subject', 'sender_name', 'sender_email', 'processed'
        ],
    'actions' => function($record){
        $links = [];

        if($record->processed)
        {
            if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_QUEUES_CREATE))
            {
                $links[] =   link_to(url('/admin/newsletters/newsletter_queues/add?newsletter_queue_id='.$record->id), 'resend', ['class' => 'btn btn-default']);
            }

            if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_QUEUES_DELETE))
            {
                $links[] =   link_to(url('/admin/newsletters/newsletter_queues/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
            }

        }else{

            if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_QUEUES_UPDATE))
            {
                $links[] =   link_to(url('/admin/newsletters/newsletter_queues/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
            }

            if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_QUEUES_DELETE))
            {
                $links[] =  link_to(url('/admin/newsletters/newsletter_queues/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
            }
        }

        return $links;

    },

    'addLink' => Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_QUEUES_CREATE)?link_to(url('/admin/newsletters/newsletter_queues/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection