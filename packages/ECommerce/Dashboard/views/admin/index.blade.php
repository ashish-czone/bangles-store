@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading">
            Dashboard
        </div>

        <div class="panel-body">
            <h3>Welcome {{Auth::user()->name}},</h3>

            <h1>Total Sales Amount Of Last Month is: {{config('catalog.currency_symbol')}} {{$lastMonthTotalSale}}</h1>
            <h3>Total Sales Amount Of Last 3 Months is: {{config('catalog.currency_symbol')}} {{$lastThreeMonthTotalSale}}</h3>
            <h4>Total Sales Amount Of Last 6 Months is: {{config('catalog.currency_symbol')}} {{$lastSixMonthTotalSale}}</h4>
        </div>
    </div>
@endsection