@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading">
            Assign Roles
        </div>
        <div class="panel-body">
            {!! BsForm::open(['url' =>  'admin/roles/roles/assign/'.$roleable->getTable().'/'.$roleable->id, 'method'  =>  'post']) !!}
            {!! BsForm::checkboxes('roleAssociations[][role_id]', null, $roles->pluck('title', 'id'), $roleable->roleAssociations->pluck('role_id')->toArray()) !!}
            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection