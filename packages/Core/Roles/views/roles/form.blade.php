@extends('layouts.app')
@section('content')
<div class="panel panel-default">
    <div class="panel-body">
        <h1>{{!isset($model)?'Add':'Edit'}} Role</h1>
        {!! BsForm::open([
        'url' => (isset($model)?'/admin/roles/roles/update/'.$model->getKey():'/admin/roles/roles/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}
        {!! \BsForm::text('title') !!}
        {{--{!! BsForm::hidden('type', isset($model)?$model->type:$type) !!}--}}
        {!! BsForm::select('type', 'Role Type', \Czone\Core\Roles\Models\Role::getTypeOptions(),isset($model)?$model->type:$type, ['placeholder'=>'Select type']) !!}
        @foreach(\Czone\Core\Authorization\Classes\Permissions::get() as $namespace => $permissions)
        {!! BsForm::checkboxes('permissions[][permission]', $namespace.' Permissions', $permissions, isset($model)?$model->permissions->pluck('permission')->toArray():[]) !!}
        @endforeach
        {!! BsForm::submit('Submit') !!}
        {!! BsForm::close() !!}
    </div>
</div>
@endsection