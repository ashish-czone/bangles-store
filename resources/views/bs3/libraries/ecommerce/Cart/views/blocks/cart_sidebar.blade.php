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
            <th>Tax Rate</th>
            <th>Tax Type</th>
            <th>Tax Amount</th>
            <th>
                Sub Total
            </th>
        </tr>
        </thead>

            <tbody v-if="cart">

                <tr v-for="(item, index) in cart.cartItems" class="item donec-condime-fermentum">
                    <td class="title text-left" data-title="Item">
                        <ul class="list-inline">
                            <li class="image">
                                <a :href="item.cartable.product_url">
                                    <img :src="item.cartable.image?item.cartable.image.file_thumbnails['SMALL']:defaultImage" :alt="item.cartable.image && item.cartable.image.alt?item.cartable.image.alt:item.cartable.title">
                                </a>
                            </li>
                            <li class="link">
                                <a :href="item.cartable.product_url">
                                    <span class="title-5">@{{item.cartable.product.title}}</span>
                                </a>
                                <br>
                                <span class="variant_title">SKU: @{{item.cartable.sku}}</span>
                                <br>
                            </li>
                        </ul>

                    </td>
                    <td class="title-1" data-title="Price">
                       @{{item.cartable.formatted_price}}
                    </td>
                    <td data-title="Quantity">
                        @{{item.quantity}}
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="total title-1" data-title="Total">
                       {{config('catalog.currency_symbol')}} @{{item.cartable.price*item.quantity}}
                    </td>
                </tr>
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

                    </div>
                    <p>Total:</p>
                    <p>Total Amount:</p>
                </td>
                <td data-title="Total" colspan="2">
                    <div id="taxesValues">

                    </div>

                    <p>  {{\Czone\ECommerce\Catalog\CatalogHelper::getFormattedPrice($cart->amount)}}</p>
                    <p>  {{\Czone\ECommerce\Catalog\CatalogHelper::getFormattedPrice($cart->amount)}} (including tax)</p>
                </td>
            </tr>

            </tfoot>



    </table>
</div>

@push('script')
    <script>
        @if($cart)
            var vm = new Vue({
                el: '#cartform',
                data: {
                    defaultImage: '{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}',
                    cart: @json($cart)
                },
                    mounted: function () {
                        Vue.EventBus.$on('updateCart', this.handleUpdateCart);
                    },
                methods: {
                    handleUpdateCart: function(cart)
                    {
                        console.log('handle update cart')
                        this.cart = cart
                    }
                }
            });
        @endif
    </script>
@endpush