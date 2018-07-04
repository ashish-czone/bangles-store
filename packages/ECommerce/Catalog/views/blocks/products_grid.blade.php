
    @foreach($products->chunk(4) as $chunk)
            <div class="row">
                    @foreach($chunk as $index => $product)
                        <div class="col-md-3 col-xs-12">
                            @component('catalog::blocks.product_card', ['product' => $product])
                            @endcomponent
                        </div>
                    @endforeach
            </div>
    @endforeach
