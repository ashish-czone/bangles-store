<div id="cartform" class="cart-sidebar">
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
            <th>Tax</th>
            <th>
                Amount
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
                                <a :href="item.cartable.product_url" style="display: block">
                                    <div class="title-4">@{{item.cartable.product?item.cartable.product.title:item.cartable.title}}</div>
                                </a>
                                <div class="text-nowrap">
                                  <span class="text-small" v-if="item.cartable.attributeValues" v-for="(attribute,index) in item.cartable.attributeValues">
                                          @{{attribute.attribute.title}}: @{{(item.cartable.attributeValues.length-1 > index)?attribute.title+',':attribute.title}}

                                  </span>
                                </div>
                                <div class="text-small">SKU: @{{item.cartable.sku}}</div>
                            </li>
                        </ul>

                    </td>
                    <td class="title-2" data-title="Price">
                       @{{item.cartable.formatted_price}}
                    </td>
                    <td data-title="Quantity">
                        @{{item.quantity}}
                    </td>
                    <td data-title="Tax">
                        <div v-if="item.taxes" v-for="(itemTax) in item.taxes">
                            @{{ itemTax.tax }} <span class="text-tiny text-nowrap">(@{{ itemTax.title + ' '+itemTax.rate+'%' }})</span>
                        </div>

                    </td>
                    <td class="total title-2" data-title="Amount">
                        @{{ getFormattedPrice(item.taxes?calculateSubTotal(item.taxes, item.cartable.price*item.quantity):item.cartable.price*item.quantity) }}
                    </td>
                </tr>
            </tbody>
        <tfoot>


           <tr><td colspan="5" class="font-bold">Order Summary</td></tr>
            <tr class="item no-border">
                <td class="hidden-1024-and-down" colspan="2">Total Price:</td>
                <td data-title="Total Price" colspan="3" class="font-bold">@{{ getFormattedPrice(cart.amount) }} (excluding tax)</td>
            </tr>
            <tr class="item no-border">
                <td class="hidden-1024-and-down" colspan="2">Total Tax: </td>
                <td data-title="Total Tax" colspan="3" class="font-bold">@{{ getFormattedPrice(cart.totalTax?cart.totalTax:0) }}</td>
            </tr>
            <tr class="item no-border">
                <td class="hidden-1024-and-down" colspan="2">Total Amount:</td>
                <td data-title="Total Amount" colspan="3" class="font-bold">@{{ getFormattedPrice(cart.totalTax?cart.amount+cart.totalTax:cart.amount) }} (including tax)</td>
            </tr>
            <tr class="item no-border">
                <td class="hidden-1024-and-down" colspan="2">Shipping Charges</td>
                <td data-title="Shipping Charges" colspan="3" class="font-bold">@{{ getFormattedPrice(cart.shippingAmount?cart.shippingAmount:0) }}</td>
            </tr>
            <tr class="item no-border">
                <td class="hidden-1024-and-down" colspan="2">Amount Payable</td>
                <td data-title="Amount Payable" colspan="3" class="font-bold">@{{ getFormattedPrice(cart.shippingAmount || cart.totalTax?(cart.amount+cart.totalTax+cart.shippingAmount):cart.amount) }}</td>
            </tr>
           <tr>
               <td colspan="5">
                   <p class="text-info">Tax and Shipping Charges will be shown, after shipping info is submitted</p>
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