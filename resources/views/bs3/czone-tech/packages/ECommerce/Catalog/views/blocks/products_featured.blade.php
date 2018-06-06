<div class="home-feature">
    <div class="container">
        <div class="group_featured_products row">
            <div class="col-md-24">
                <div class="home_fp">
                    <h6 class="general-title">{{$title}}</h6>
                    <div class="home_fp_wrapper">
                        <div id="home_fp">
                            @foreach($products as $key=>$product)
                            <div class="element no_full_width not-animated" data-animate="fadeInUp" data-delay="{{$key*200}}">
                                @component('catalog::blocks.product_card', ['product' => $product, 'modalHref' => route('product.shortview', [$product->slug]), 'modalTarget' => '#quick-shop-modal', 'thumbnail' => 'MEDIUM'])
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
<div id="quick-shop-modal" class="modal in" role="dialog" aria-hidden="false" tabindex="-1" data-width="800">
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
    $("#quick-shop-modal").on("show.bs.modal", function(e) {
        var link = $(e.relatedTarget);
        $("#quick-shop-modal .modal-body").html('')
        $("#quick-shop-modal .modal-body").load(link.data("href"));
    });
</script>
@endpush
