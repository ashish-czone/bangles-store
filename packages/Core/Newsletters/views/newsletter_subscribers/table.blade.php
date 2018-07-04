@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Newsletter Subscribers</h1>
    @component('crud::elements.search', [
        'url' => '/admin/newsletters/newsletter_subscribers/index',
        'schema' => $schema,
        'keyword' => false
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> [
        'id', 'email' => [
        'render' => function($subscriber){
            return $subscriber->email?$subscriber->email:$subscriber->registration->email;
        }],
        'status'
        ],

    'actions' => function($record){

    $links = [];

    if($record->status==\Czone\Core\Newsletters\Models\NewsletterSubscriber::STATUS_SUBSCRIBED){

 if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_SUBSCRIBERS_UPDATE))
        {
            $links[] =   link_to(url('/admin/newsletters/newsletter_subscribers/setStatus/'.$record->id.'/'.\Czone\Core\Newsletters\Models\NewsletterSubscriber::STATUS_UNSUBSCRIBED), 'UnSubscribe', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_SUBSCRIBERS_DELETE))
        {
            $links[] =  link_to(url('/admin/newsletters/newsletter_subscribers/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

    } elseif($record->status==\Czone\Core\Newsletters\Models\NewsletterSubscriber::STATUS_UNSUBSCRIBED){

        if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_SUBSCRIBERS_UPDATE))
        {
            $links[] =   link_to(url('/admin/newsletters/newsletter_subscribers/setStatus/'.$record->id.'/'.\Czone\Core\Newsletters\Models\NewsletterSubscriber::STATUS_SUBSCRIBED), 'Subscribe', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_SUBSCRIBERS_DELETE))
        {
            $links[] = link_to(url('/admin/newsletters/newsletter_subscribers/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

    }



    return $links;

    },

    'addLink' => Auth::user()->hasPermission(\Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_SUBSCRIBERS_CREATE)?link_to(url('/admin/newsletters/newsletter_subscribers/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
    @endcomponent
@endsection