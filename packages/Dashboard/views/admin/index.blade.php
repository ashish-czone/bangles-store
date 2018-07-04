@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading">
            Dashboard
        </div>

        <div class="panel-body">
            <h3>Welcome {{Auth::user()->name}},</h3>

        </div>
    </div>
@endsection