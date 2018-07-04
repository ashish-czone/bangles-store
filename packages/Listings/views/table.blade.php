@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Users</h1>
    <SearchForm data-react="SearchForm"
                action="{{url('/admin/users/users')}}"
                schema="{{json_encode($schema)}}"
    ></SearchForm>
    <CrudTable data-react="CrudTable"
              data="{{json_encode($data)}}"
               baseurl="{{url('/admin/users/users')}}"
              headings="{{json_encode(['title'])}}"
    ></CrudTable>
@endsection