<div>
    {{--<div>Cart</div>--}}
    <table class="table table-responsive">
        <thead>
        <tr>
            <th>

            </th>
            <th>
                Product
            </th>
            <th>
                Price
            </th>
            <th>
                Quantity
            </th>
            <th>
                Sub Total
            </th>
        </tr>
        </thead>

        @if($cart)
            <tbody>
            @php $totalTax = 0.0; @endphp
            @foreach($cart->cartItems as $item)
                @php
                    $product = $item->cartable;

                    $tax = 0.0;
                         if($product->taxClass && !$product->taxClass->taxRules->isEmpty())
                         {
                             foreach($product->taxClass->taxRules as $rule)
                             {
                                $tax += calculateTax($product->price, $item->quantity, $rule->rate);
                             }
                         }
                     $totalTax += $tax;
                        // shows total tax with total amount
                @endphp
                <tr>
                    <td>
                        <img width="150" class="img-responsive img-thumbnail" id="main-image" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['SMALL']:null)}}" />
                    </td>
                    <td>
                        {{$product->title}}
                    </td>
                    <td>
                        {{config('catalog.currency_symbol')}} {{$product->price}}
                    </td>
                    <td>
                        {{$item->quantity}}
                    </td>
                    <td>
                        {{config('catalog.currency_symbol')}} {{$product->price*$item->quantity}}
                    </td>
                </tr>
            @endforeach

            <tr>
                <td colspan="4">Taxes</td>
                <td>{{config('catalog.currency_symbol')}} {{$totalTax}}</td>
            </tr>
            <tr>
                <td colspan="4">Total</td>
                <td>{{config('catalog.currency_symbol')}} {{$cart->amount}}</td>
            </tr>

            <tr>
                <td colspan="4">Total Amount</td>
                <td>{{config('catalog.currency_symbol')}} {{$cart->amount + $totalTax}} (including tax)</td>
            </tr>

            </tbody>
        @endif


    </table>
</div>