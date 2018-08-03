<div id="cartform">
    {{--<div>Cart</div>--}}
    <table class="cart-items haft-border">
        <thead>
        <tr class="top-labels">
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

            @php
                $sessionData = Session::get(Request::route('key'));


                $totalTax = 0.0;

            @endphp
            @foreach($cart->cartItems as $item)
                @php
                    $product = $item->cartable;

                    /*$tax = 0.0;
                         if($product->taxClass && !$product->taxClass->taxRules->isEmpty())
                         {
                             foreach($product->taxClass->taxRules as $rule)
                             {
                                $tax += calculateTax($product->price, $item->quantity, $rule->rate);
                             }
                         }
                     $totalTax += $tax;*/
                        // shows total tax with total amount
                @endphp
                <tr class="item donec-condime-fermentum">
                    <td class="title text-left" data-title="Item">
                        <ul class="list-inline">
                            <li class="image">
                                <a href="{{route('product.view', $item->cartable_type == 'products'?['product' => $product->slug]:['product' => $product->product->slug, 'variant' => $product->id])}}">
                                    <img src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['SMALL']:NULL)}}" alt="{{$product->image && $product->image->alt?$product->image->alt:$product->title}}">
                                </a>
                            </li>
                            <li class="link">
                                <a href="{{route('product.view', $item->cartable_type == 'products'?['product' => $product->slug]:['product' => $product->product->slug, 'variant' => $product->id])}}">
                                    <span class="title-5">{{$product->product->title}}</span>
                                </a>
                                <br>
                                <span class="variant_title">SKU: {{$product->sku}}</span>
                                <br>
                            </li>
                        </ul>

                    </td>
                    <td class="title-1" data-title="Price">
                       {{$product->formatted_price}}
                    </td>
                    <td data-title="Quantity">
                        {{$item->quantity}}
                    </td>
                    <td class="total title-1" data-title="Total">
                        {{\Czone\ECommerce\Catalog\CatalogHelper::getFormattedPrice($product->price*$item->quantity)}}
                    </td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
            <tr>
                <td colspan="4">
                    <p class="text-info">Tax will be shown, after shipping info is submitted.</p>
                </td>
            </tr>

            <tr class="bottom-summary">
                <td colspan="2">
                    <div id="taxesName">
                        <p>Taxes:</p>
                    </div>
                    <p>Total:</p>
                    <p>Total Amount:</p>
                </td>
                <td data-title="Total" colspan="2">
                    <div id="taxesValues">
                        <p>  {{\Czone\ECommerce\Catalog\CatalogHelper::getFormattedPrice($totalTax)}}</p>
                    </div>

                    <p>  {{\Czone\ECommerce\Catalog\CatalogHelper::getFormattedPrice($cart->amount)}}</p>
                    <p>  {{\Czone\ECommerce\Catalog\CatalogHelper::getFormattedPrice($cart->amount + $totalTax)}} (including tax)</p>
                </td>
            </tr>

            </tfoot>
        @endif


    </table>
</div>