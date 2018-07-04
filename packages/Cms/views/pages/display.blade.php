@extends('layouts.app', ['meta_description' =>  $page->metafields_description])
@section('title')
    {{!empty($page->metafields_title)?$page->metafields_title:$page->title}}
@endsection
@section('content')
    {!! $page->description !!}
@endsection