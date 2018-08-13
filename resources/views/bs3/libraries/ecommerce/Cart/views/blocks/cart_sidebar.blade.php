<div id="cartform">
    {{--<div>Cart</div>--}}
    <table class="cart-items haft-border" v-if="cart">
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
            <th>Tax </th>
            <th>Tax Amount</th>
            <th>
                Sub Total
            </th>
        </tr>
        </thead>
        <tbody>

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
                    <td>
                        <div v-if="item.taxes" v-for="(itemTax) in item.taxes">
                            @{{ itemTax.title + ' '+itemTax.rate+'%' }}
                        </div>
                    </td>
                    <td>
                        <div v-if="item.taxes" v-for="(itemTax) in item.taxes">
                            @{{ itemTax.tax }}
                        </div>
                    </td>
                    <td class="total title-1" data-title="Total">
                       {{config('catalog.currency_symbol')}} @{{item.taxes?calculateSubTotal(item.taxes, item.cartable.price*item.quantity):item.cartable.price*item.quantity}}
                    </td>
                </tr>
            </tbody>
        <tfoot>
            <tr>
                <td colspan="6">
                    <p class="text-info">Tax will be shown, after shipping info is submitted(for INDIA only).</p>
                </td>
            </tr>

            <tr class="bottom-summary">
                <td colspan="3">
                    <p v-if="cart.totalTax">Total Tax: </p>
                    <p>Total:</p>
                    <p v-if="cart.totalTax">Total Amount:</p>
                    <p v-if="cart.shippingAmount">Shipping Charges</p>
                    <p v-if="cart.shippingAmount">Amount Payable</p>
                </td>
                <td data-title="Total" colspan="3">
                    <p v-if="cart.totalTax">{{config('catalog.currency_symbol')}} @{{ cart.totalTax.toFixed(2) }}</p>
                    <p>{{config('catalog.currency_symbol')}} @{{ cart.amount}}  (excluding tax)</p>
                    <p v-if="cart.totalTax">{{config('catalog.currency_symbol')}} @{{ cart.totalTax?cart.amount+cart.totalTax:cart.amount }} (including tax)</p>
                    <p v-if="cart.shippingAmount">{{config('catalog.currency_symbol')}} @{{cart.shippingAmount.toFixed(2)}}</p>
                    <p v-if="cart.shippingAmount">{{config('catalog.currency_symbol')}} @{{(cart.amount+cart.totalTax+cart.shippingAmount).toFixed(2)}}</p>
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
                    totalTax: 0.0,
                    defaultImage: '{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}',
                    cart: @json($cart)
                },
                    mounted: function () {
                        Vue.EventBus.$on('updateCart', this.handleUpdateCart);
                    },
                methods: {
                        calculateSubTotal: function(taxes, total)
                        {
                            let subTotalTax = 0.0

                            for(let i in taxes)
                            {
                                //subTotalTax +=  parseFloat(taxes[i])
                                subTotalTax +=  parseFloat(taxes[i].tax)
                            }

                            return subTotalTax+parseFloat(total)
                        },
                    handleUpdateCart: function(cart)
                    {
                        this.cart = cart
                    }
                }
            });
        @endif
        //# sourceURL=cart_sidebar.js
    </script>
@endpush