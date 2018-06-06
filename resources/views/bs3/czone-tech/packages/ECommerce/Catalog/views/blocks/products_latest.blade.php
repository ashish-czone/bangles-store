<div class="home-newproduct">
    <div class="container">
        <div class="group_home_products row">
            <div class="col-md-24">
                <div class="home_products">
                    <h6 class="general-title">New Products</h6>
                    <div class="home_products_wrapper">
                        <div id="home_products">
                            @foreach($products as $product)
                            <div class="element no_full_width col-md-8 col-sm-8 not-animated" data-animate="fadeInUp" data-delay="0">
                                @component('catalog::blocks.product_card', ['product' => $product, 'modalHref' => route('product.shortview', [$product->slug]), 'modalTarget' => '#latest-quick-shop-modal', 'thumbnail' => 'LARGE'])
                                @endcomponent
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="latest-quick-shop-modal" class="modal in" role="dialog" aria-hidden="false" tabindex="-1" data-width="800">
    <div class="modal-backdrop in" style="height: 742px;">
    </div>
    <div class="modal-dialog rotateInDownLeft animated">
        <div class="modal-content">
            <div class="modal-header">
                <i class="close fa fa-times btooltip" data-toggle="tooltip" data-placement="top" title="" data-dismiss="modal" aria-hidden="true" data-original-title="Close"></i>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    // Fill modal with content from link href
    $("#latest-quick-shop-modal").on("show.bs.modal", function(e) {
        var link = $(e.relatedTarget);
        $("#latest-quick-shop-modal .modal-body").html('')
        $("#latest-quick-shop-modal .modal-body").load(link.data("href"));
    });
</script>
@endpush