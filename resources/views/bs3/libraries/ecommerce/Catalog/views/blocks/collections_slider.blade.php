<div class="home-popular-collections">
    <div class="container">
        <div class="group_home_collections row">
            <div class="col-md-24">
                <div class="home_collections">
                    <h6 class="general-title">Popular Collections</h6>
                    <div class="home_collections_wrapper">
                        <div id="home_collections">
                            <!--Start Collection loop -->
                            <div class="home_collections_item">
                                <div class="home_collections_item_inner">
                                    <div class="collection-details">
                                        <a href="./collection.html" title="Browse our Bracelets">
                                            <img src="{{asset(theme_url('images/demo_270x270.png'))}}" alt="Bracelets">
                                        </a>
                                    </div>
                                    <div class="hover-overlay">
                                        <span class="col-name"><a href="./collection.html">Bracelets</a></span>
                                        <div class="collection-action">
                                            <a href="./collection.html">See the Collection</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--End Collection loop -->
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@push('script')
<script>
    $(document).ready(function() {
        $('.collection-details').hover(
            function() {
                $(this).parent().addClass("collection-hovered");
            },
            function() {
                $(this).parent().removeClass("collection-hovered");
            });
    });
</script>
@endpush