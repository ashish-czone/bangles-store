{!! BsForm::text('settings[catalog.currency_symbol]', 'Currency Symbol', config('catalog.currency_symbol')) !!}
<h4>Filters</h4>
{!! BsForm::number('settings[catalog.filter_price_steps]', 'Price Filter: Number of Steps', config('catalog.filter_price_steps')) !!}
{!! BsForm::number('settings[catalog.filter_price_step_size]', 'Price Filter: Size of each step', config('catalog.filter_price_step_size')) !!}

<div>
    <h4>Product Thumbnails</h4>
    <div class="row d-flex align-items-center">
        <div class="col">Small Size</div>
        <div class="col">{!! BsForm::text('settings[products.thumbnails.SMALL.width]', 'Width', config('products.thumbnails.SMALL.width', NULL)) !!}</div>
        <div class="col">{!! BsForm::text('settings[products.thumbnails.SMALL.height]', 'Height', config('products.thumbnails.SMALL.height', NULL)) !!}</div>
    </div>
    <div class="row d-flex align-items-center">
        <div class="col">Medium Size</div>
        <div class="col">{!! BsForm::text('settings[products.thumbnails.MEDIUM.width]', 'Width', config('products.thumbnails.MEDIUM.width', NULL)) !!}</div>
        <div class="col">{!! BsForm::text('settings[products.thumbnails.MEDIUM.height]', 'Height', config('products.thumbnails.MEDIUM.height', NULL)) !!}</div>
    </div>
    <div class="row d-flex align-items-center">
        <div class="col">Large Size</div>
        <div class="col">{!! BsForm::text('settings[products.thumbnails.LARGE.width]', 'Width', config('products.thumbnails.LARGE.width', NULL)) !!}</div>
        <div class="col">{!! BsForm::text('settings[products.thumbnails.LARGE.height]', 'Height', config('products.thumbnails.LARGE.height', NULL)) !!}</div>
    </div>
</div>

<div>
    <h4>Category Thumbnails</h4>
    <div class="row d-flex align-items-center">
        <div class="col">Size</div>
        <div class="col">{!! BsForm::text('settings[product_categories.thumbnails.SMALL.width]', 'Width', config('product_categories.thumbnails.SMALL.width', NULL)) !!}</div>
        <div class="col">{!! BsForm::text('settings[product_categories.thumbnails.SMALL.height]', 'Height', config('product_categories.thumbnails.SMALL.height', NULL)) !!}</div>
    </div>
</div>