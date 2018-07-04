@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h1>My Orders</h1>
            {{$orders->links()}}
            <table class="table table-striped table-responsive">
                <thead>
                <tr>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total(without Taxes)</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @if(!$orders->isEmpty())
                    @foreach($orders as $order)
                    <tr>
                        <td><a href="{{route('orders.view', $order->id)}}" title="order reference">#{{$order->id}}</a></td>
                        <td>{{$order->created_at}}</td>
                        <td>{{$order->status}}</td>
                        <td><span class="money">{{config('catalog.currency_symbol')}} {{$order->total_amount}}</span></td>
                        <td>
                            @if($order->status  !=  \Czone\Sales\Models\Order::STATUS_CANCELED)
                            <a class="btn btn-default" href="{{route('orders.invoice', $order->id)}}">Download Invoice</a>

                                <a class="btn btn-warning" href="{{route('order.updateStatus', ['order' =>  $order->id, 'status'    =>  \Czone\Sales\Models\Order::STATUS_CANCELED])}}">Cancel</a>
                            @endif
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
            {{$orders->links()}}
        </div>
    </div>
@endsection