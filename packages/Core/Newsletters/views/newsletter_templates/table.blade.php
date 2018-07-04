@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Newsletter Templates</h1>
    @component('crud::elements.search', [
        'url' => '/admin/newsletters/newsletter_templates/index',
        'schema' => $schema,
        'keyword' => false
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> [
        'id', 'subject', 'sender_name', 'sender_email',
        ],
    'actions' => function($record){

        $links = [];

        if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_QUEUES_CREATE))
        {
            $links[] =  link_to(url('/admin/newsletters/newsletter_queues/add?newsletter_template_id='.$record->id), 'send', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_TEMPLATES_UPDATE))
        {
            $links[] = link_to(url('/admin/newsletters/newsletter_templates/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_TEMPLATES_DELETE))
        {
            $links[] =  link_to(url('/admin/newsletters/newsletter_templates/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;

    },
    'addLink' =>Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_TEMPLATES_CREATE)?link_to(url('/admin/newsletters/newsletter_templates/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection