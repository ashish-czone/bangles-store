@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Notification Templates</h1>
    @component('crud::elements.search', [
        'url' => '/admin/notifications/notification_templates/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title', 'channel'],
    'actions' => function($record){
    $links = [];

        if(Auth::user()->hasPermission(\Czone\Core\Notifications\NotificationsConstants::PERM_NOTIFICATIONS_UPDATE))
        {
            $links[] =  link_to(url('/admin/notifications/notification_templates/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }
      return $links;
    }
    ])
    @endcomponent
@endsection