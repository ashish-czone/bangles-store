@extends('layouts.app')
@section('content')
    <h1>Regenerate Thumbnails</h1>
    <div class="panel panel-default">
        <div class="panel-body">
          @if($count)
            <p>Thumbnails regenerated successfully for {{$count}} products: <a href="{{route('admin.index')}}">back to dashboard</a></p>
                @foreach ($products as $product)
                    @foreach ($product->images as $image)
                        <h4>{{$product->title}}</h4>
                        <img title="orignal" src="{{$image->file}}">
                        <img title="large" src="{{$image->file_thumbnails['LARGE']}}">
                        <img title="medium" src="{{$image->file_thumbnails['MEDIUM']}}">
                        <img title="small" src="{{$image->file_thumbnails['SMALL']}}">
                    @endforeach
                @endforeach
          @else
            <p>Redirected here by mistake <a href="{{route('admin.index')}}">back to dashboard</a></p>
          @endif
        </div>
    </div>
@endsection