@extends('layouts.app')
@section('content')
    <div style="min-height: 300px; display: flex; justify-content: center; align-items: center; ">
        <h1>Sorry but the page you entered does not exist on our site!</h1><br/>
        <p><a href="{{route('home')}}">Check out other interesting content on our site</a></p>
    </div>

@endsection