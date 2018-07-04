<div class="header-wrapicon1 hover-popup-trigger mini-cart" id="cart-overlay">
    <a class="mini-cart-heading hover-popup-trigger-heading with-shadow cover skip-link skip-cart">
        <span class="mini-cart-heading-elements-wrapper">
            <span class="dg-minibag-icon"></span>
            <span class="header-notification-count count">@{{ cart.cartItems?getTotalQuantity():0 }}</span>
            <span class="caret"></span>
        </span>

    </a>

    <div class="hover-popup hover-popup-bottom-right header-cart mini-cart-content">
        <template v-if="cart.cartItems && cart.cartItems.length > 0">
            <ol id="cart-sidebar" class="mini-products-list clearer">
                <template v-for="(item, index) in cart.cartItems">
                <li class="item">
                    <a :href="item.cartable.product_url" :title="item.cartable.title" class="product-image"><img :src="item.cartable.image && item.cartable.image.file_thumbnails.SMALL" :alt="item.cartable.title"></a>
                    <div class="product-details">
                        <a :href="deleteUrl+'/'+item.id" title="Remove This Item" onclick="return confirm('Are you sure you would like to remove this item from the shopping Bag?');" class="btn-remove"><i class="fa fa-remove"></i></a>

                        <div class="product-name"><a :href="item.cartable.product_url">@{{ item.cartable.title }}</a></div>
                        <strong>@{{ item.quantity }}</strong> x


                        <span class="price">{{config('catalog.currency_symbol')}}@{{ item.cartable.price }}</span>

                    </div>
                </li>

                </template>
            </ol>
            <div class="subtotal">
                <span>Shopping Bag Subtotal:</span> <span class="price">{{config('catalog.currency_symbol')}}@{{ cart.amount }}</span>                                                                      </div>
            <div>
            <div class="actions clearer">
                <button id="view-all-minicart" type="button" title="View all items in your shopping bag" class="button btn-inline" onclick="setLocation('{{route('cart.checkout')}}')"><span><span>View All</span></span></button>

                <button id="btn-checkout-minicart" type="button" title="Proceed to Checkout" class="button btn-checkout btn-inline " onclick="setLocation('{{route('checkout.init')}}')"><span><span>Proceed to Checkout</span></span></button>
            </div>
            </div>
        </template>
        <template v-if="!cart.cartItems || cart.cartItems.length === 0">
            <div>There are no items in your cart!</div>
        </template>
    </div>
</div>
@push('script')
<script>
    new Vue({
        el:'#cart-overlay',
        data:{
            cart: {!! json_encode(app(\Czone\ECommerce\Cart\Controllers\CartController::class)->blockCart()) !!},
            deleteUrl: "{{url('/cart/remove/')}}"

        },
        mounted: function () {
            Vue.EventBus.$on('cart_changed', this.update);
        },
        methods:{
            update: function (cart) {
                this.cart = cart;
            },
            getTotalQuantity(){
                return _.reduce(this.cart.cartItems, function (sum, item) {
                    return sum + item.quantity;
                }, 0);
            }
        }
    })

    //# sourceURL   =   popupCart.js

</script>
@endpush