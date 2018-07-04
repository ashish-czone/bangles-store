<div onClick="addToCart(event, this, '{{route('cart.add', ['product_id' => $product->id])}}')">
    <span>Add To Cart</span><i class="fa fa-spinner fa-spin hidden"></i>
</div>
@push('script')
<script>

    function addToCart(evt, ele, url) {
        $(ele).find('fa-spinner').removeClass('hidden');
        $.post(url, function (data) {
            $(ele).find('fa-spinner').addClass('hidden');
            Vue.EventBus.$emit('cart_changed', data);
        })
        evt.preventDefault();
    }
</script>
@endpush