@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h1>Watches</h1>
            {{$watches->links()}}
            <table class="table table-striped table-responsive">
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Title</th>
                    <th>Sku</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @if(!$watches->isEmpty())
                    @foreach($watches as $watch)
                        <tr>
                            @if($watch->watchable->image)
                                <td>
                                    <a href="{{route('product.view', $watch->watchable->slug)}}" title="{{$watch->watchable->title}}">
                                        <img alt="no image" class="img-thumbnail" width="65" src="{{$watch->watchable->image->file}}" />
                                    </a>
                                </td>
                            @else
                                <td>No Image</td>
                            @endif
                            <td><a href="{{route('product.view', $watch->watchable->slug)}}" title="{{$watch->watchable->title}}">{{$watch->watchable->title}}</a></td>
                            <td>{{$watch->watchable->sku}}</td>
                            <td><span class="money">{{config('catalog.currency_symbol')}} {{$watch->watchable->price}}</span></td>
                            <td>
                                {!! BsForm::open(['route' => ['watches.delete', $watch->watchable_type, $watch->watchable_id]]) !!}
                                    <button type="submit" class="btn btn-default">Unwatch</button>
                                {!! BsForm::close() !!}
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-center" colspan="5">- No Records Found -</td>
                    </tr>
                @endif
                </tbody>
            </table>
            {{$watches->links()}}
        </div>
    </div>
@endsection