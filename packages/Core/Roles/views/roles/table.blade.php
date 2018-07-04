@extends('layouts.app')
@section('content')
<h1 class="text-primary">List: Roles</h1>
@component('crud::elements.search', [
        'url' => '/admin/roles/roles/index',
        'schema' => $schema,
    'keyword'   => false
    ])
@endcomponent
@component('crud::elements.table', [
'records' => $data,
'headings'=> ['id', 'title', 'type', 'created_at'],
    'actions' => function($record) {

        $links = [];

        if(Auth::user()->hasPermission(\Czone\Core\Roles\RolesConstants::PERM_ROLES_UPDATE))
        {
            $links[] = link_to(url('/admin/roles/roles/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Core\Roles\RolesConstants::PERM_ROLES_DELETE))
        {
            $links[] = link_to(url('/admin/roles/roles/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Core\Roles\RolesConstants::PERM_ROLES_CREATE)?link_to(url('/admin/roles/roles/add?type='.$type), 'Add', ['class' => 'btn btn-primary']):''

    ])
@endcomponent
@endsection