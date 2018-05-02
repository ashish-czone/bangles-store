{!! BsForm::open(['method' => 'get']) !!}
<div class="sb-wrapper">
    <div class="filter-tag-group">
    <h6 class="sb-title">Filter</h6>
    <!-- tags groupd 1 -->
    @foreach($attributes as $attribute)
        @if(!$attribute->attributeValues->isEmpty())
            <div class="tag-group" id="coll-filter-1">
        <p class="title">
            {{$attribute->title}}
        </p>
        <ul>
            <li>
                {!! BsForm::checkboxes2($attribute->title.'[]', null, $attribute->attributeValues->pluck('title', 'title'), Request::input($attribute),
            false,
            ['onChange' => 'this.form.submit()']
            ) !!}
            </li>
        </ul>
    </div>
        @endif
    @endforeach
    <!-- tags groupd 3 -->
    @php


        $stepsArray = [];
        $gapAmount = config('catalog.filter_price_step_size');

        for($step = 1; $step <= config('catalog.filter_price_steps'); $step++)
            {
                $amount = $step*$gapAmount;

                if($step==1)
                {
                    $stepsArray['0-'.$amount] = '0 - '.$amount;
                }else if($step == config('catalog.filter_price_steps')){
                    $stepsArray[($step-1)*$gapAmount.'-9999999'] = 'Above '.($step-1)*$gapAmount;
                }else{
                    $stepsArray[($step-1)*$gapAmount.'-'.$amount] = ($step-1)*$gapAmount.' - '.$amount;
                }

            }
    @endphp
    @if(count($stepsArray))
        <div class="tag-group" id="coll-filter-3">
        <p class="title">
            Price
        </p>
        <ul>
            <li>
                {!! BsForm::checkboxes2('price_range[]', null, $stepsArray, Request::input('price_range'),
                false,
                ['onChange' => 'this.form.submit()']
                ) !!}
            </li>
        </ul>
    </div>
    @endif
    <!-- tags groupd 3 -->
</div>
</div>

@if(!$vendors->isEmpty())
<div class="sb-wrapper left-sample-block">
    <h6 class="sb-title">Product Vendors</h6>
    <ul class="list-unstyled sb-content list-styled">
        <li>
            {!! BsForm::checkboxes2('vendor[]', null, $vendors->pluck('vendor', 'vendor'), Request::input('vendor'),
                        false,
                        ['onChange' => 'this.form.submit()']
                        ) !!}
        </li>
    </ul>
</div>
@endif
@if(!$productTypes->isEmpty())
<div class="sb-wrapper left-sample-block">
    <h6 class="sb-title">Product Types</h6>
    <ul class="list-unstyled sb-content list-styled">
        <li>
            {!! BsForm::checkboxes2('product_type[]', null, $productTypes->pluck('product_type', 'product_type'), Request::input('product_type'),
                       false,
                       ['onChange' => 'this.form.submit()']
                       ) !!}
        </li>
    </ul>
</div>
@endif
{!! BsForm::close() !!}