@extends('layouts.app')
@section('content')
    <h1>{{!isset($model)?'Add':'Edit'}} User</h1>
    <CrudForm data-react="CrudForm"
              successmessage="Record has been saved"
              successredirect="{{url('/admin/users/users/index')}}"
              action="{{url(isset($model)?'/admin/users/users/update/'.$model->getKey():'/admin/users/users/save')}}"
              schema="{{json_encode($schema)}}"
              model="{{isset($model)?json_encode($model):null}}"></CrudForm>
@endsection