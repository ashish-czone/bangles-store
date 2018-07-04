@extends('layouts.app')
@section('content')
<h1 class="text-primary">List: Users</h1>
@component('crud::elements.search', [
        'url' => '/admin/users/users/index',
        'schema' => $schema,
    'keyword'   => true
    ])
@endcomponent
@component('crud::elements.table', [
'records' => $data,
'headings'=> ['id', 'name', 'status', 'created_at', 'email'=>[
        'render' => function($record){
            return $record->registration->email;
        },
        'sorting' => false
        ], 'last_logged_in'=>[
        'render' => function($record){
            return $record->registration->last_logged_in;
        },
        'sorting' => false
        ]
        ],
    'actions' => function($record){

        $links = [];

        if(Auth::user()->hasPermission(\Czone\Core\Roles\RolesConstants::PERM_ROLES_ASSIGN))
        {
            $links[] = link_to(url('/admin/roles/roles/showAssign/'.$record->getTable().'/'.$record->getKey()), 'role', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Core\Users\UsersConstants::PERM_USERS_UPDATE))
        {
            if(!$record->is_super_admin || ($record->is_super_admin && Auth::user()->is_super_admin)){
                $links[] = link_to(url('/admin/users/users/edit/'.$record->getKey()), 'edit', ['class' => 'btn btn-default']);
            }

        }

        if(Auth::user()->hasPermission(\Czone\Core\Users\UsersConstants::PERM_USERS_DELETE) && !$record->is_super_admin)
        {
            $links[] = link_to(url('/admin/users/users/delete/'.$record->getKey()), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Core\Users\UsersConstants::PERM_USERS_CREATE)?link_to(url('/admin/users/users/add'), 'Add', ['class' => 'btn btn-primary']):''

    ])
@endcomponent
@endsection