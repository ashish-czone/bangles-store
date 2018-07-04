<style>
       

    th{ font-weight: bold; height: 20px;padding: 4px;background-color: #999999;}
       td{ border: 1px solid #ddd; height:20px;padding: 4px; width: 50%;}

       a{ color: #000000;}
</style>



<div align="center"><u><b style="font-size:14px;">{{config('app.name')}} - INVOICE</b></u></div>
<br>
<br>
<table>
    <thead>
        <tr>
            <th>INVOICE NO :</th>
            <th>INVOICE DATE :</th>
            <th>TRANSACTION :</th>
            <th>BUYER :</th>
        </tr>
    </thead>
       <tbody>
            <tr>
               <td>{{ $invoice->id }}</td>
                <td>{{$invoice->created_at}}</td>
                <td><br/>Payment Method: {{$invoice->order->paymentMethod->title}}</td>
               <td>
                  USER ID: {{$invoice->order->customer->id}}<br/>Name: {{$invoice->order->customer->name}}<br/>Email: {{$invoice->order->customer->email}}<br/>
                    Ship To: {!! $invoice->order->billingAddress->formatted_address !!}
               </td>
           </tr>
       </tbody>
</table>
<br/><br/>
<table style="border: 1px solid #333333;width: 100%;" cellpadding="0" cellspacing="0">
    <thead>
       <tr>
               <th width="60%">ITEM</th>
               <th width="25%">AMOUNT</th>
                <th width="15%">QUANTITY</th>
           </tr>
    </thead>
    <tbody>
    @php $totalTax = 0.0; @endphp
       @foreach($invoice->order->items as $item)
        @php
            $totalTax += $item->tax_amount;
            // shows total tax with total amount
        @endphp
                <tr>
           
                   <td style="width: 60%;">                     
                        <p>{{ $item->orderable->title }}</p>
                   </td>

                    <td style="width: 25%;">
                        <p align="center">{{config('catalog.currency_symbol')}} {{ $item->price }}</p>
                    </td>
                    <td style="width: 15%;">
                         <p align="center">{{ $item->quantity }}</p>
                    </td>
              </tr>
        @endforeach
    </tbody>
</table>
<br/>
<p>ORDER REF NO – {{ $invoice->order->id }} </p>
<p>TOTAL TAXES – {{config('catalog.currency_symbol')}} {{$totalTax}}</p>
<p>TOTAL AMOUNT –</p> {{config('catalog.currency_symbol')}} {{$invoice->order->total_amount}}
<p>TOTAL AMOUNT – {{config('catalog.currency_symbol')}} {{ $invoice->order->total_amount+$totalTax }} (including tax)</p>

<div title="footer">
       <div align="center" style="margin-bottom:8px;">
               <a href="{{config('app.url')}}">{{config('app.url')}}</a></div>
       
   
</div>

<p align="center">(This is a system generated invoice)</p>