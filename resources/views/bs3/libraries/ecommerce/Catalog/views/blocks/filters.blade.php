{!! BsForm::open(['method' => 'get']) !!}
<div class="sb-wrapper">
    <div class="filter-tag-group">
    <h6 class="sb-title">Filter</h6>
    <!-- tags groupd 1 -->
    @foreach($attributes as $attribute)
        @if(!$attribute->attributeValues->isEmpty())
            <div class="tag-group filter-option filter-{{strtolower($attribute->title)}}" id="coll-filter-1">
        <p class="title">
            {{$attribute->title}}
        </p>
        <ul>
            <li>


                @foreach($attribute->attributeValues->pluck('title', 'title') as $attributeValue)
                    <div class="checkbox">
                        <input name="{{$attribute->title}}[]" value="{{$attributeValue}}" type="checkbox" id="{{$attribute->title.'-'.$attributeValue}}" onchange="this.form.submit()"
                        @if(in_array($attributeValue, Request::input($attribute->title, [])))
                            checked="checked"
                        @endif
                        >
                        {{--@if(strtolower($attribute->title) == 'color')
                        <label for="{{$attribute->title.'-'.$attributeValue}}" class="btooltip" style="background-color: {{str_slug($attributeValue)}}" data-toggle="tooltip" title="{{$attributeValue}}">
                        </label>
                            @else
                            <label for="{{$attribute->title.'-'.$attributeValue}}">
                                <span>{{$attributeValue}}</span>
                            </label>
                        @endif--}}
                        <label for="{{$attribute->title.'-'.$attributeValue}}">
                            <span>{{$attributeValue}}</span>
                        </label>
                    </div>
                @endforeach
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
        <div class="filter-option filter-price" id="coll-filter-3">
        <p class="title">
            Price
        </p>
        <ul>
            <li>

                @foreach($stepsArray as $step)
                <div class="checkbox">
                    <input name="price_range[]" value="{{$step}}" type="checkbox" id="{{'price_range-'.$step}}" onchange="this.form.submit()"
                           @if(in_array($step, Request::input('price_range', [])))
                           checked="checked"
                            @endif
                    >

                        <label for="{{'price_range-'.$step}}">
                            <span>{{$step}}</span>
                        </label>
                </div>
                    @endforeach
            </li>
        </ul>
    </div>
    @endif
    <!-- tags groupd 3 -->
</div>
</div>

{{--@if(!$vendors->isEmpty())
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
@endif--}}
{!! BsForm::close() !!}
@push('style')
<style>
    .filter-option{
        margin-bottom: 10px;
    }

    .filter-option .title{
        text-transform: capitalize;
    }

    .filter-option > ul{
        max-height: 200px;
        overflow: scroll;
    }



    .filter-option .checkbox input[type=checkbox]{
        display: none;
    }

    .filter-option .checkbox label{
        display: flex;
        align-items: center;
    }

    .filter-option .checkbox label:after {
        display: inline-block;
        position: absolute;
        left: 0;
        content: " ";
        border: 2px solid #cccccc;
        width: 16px;
        height: 16px;
        background-color: white;
    }

    .filter-option  .checkbox label:hover:after, .filter-option  .checkbox input:checked + label:after {
        background-color: #666666;
    }

    .filter-size input[type=checkbox]{
        display: none;
    }

    .filter-option.filter-size .checkbox label:after {
        display: none;
    }

    .filter-size .checkbox{
        display: inline-block;
        margin: 0 15px 0 0;
    }

    .filter-size .checkbox label{
        display: inline-block;
        background: transparent;
        border: 1px solid #eaeaea;
        height: 30px;
        width: 30px;
        text-align: center;
        line-height: 28px;
        padding: 0;
        margin: 0;
        text-transform: capitalize;
        transition: all 0.4s ease-out;
        overflow: hidden;
    }

    .filter-size  .checkbox label:hover, .filter-size  .checkbox input:checked + label{
        color: #fff;
        background: #a07936;
    }

    /**Color filter*/
    /*.filter-option.filter-color .checkbox label:after {
        display: none;
    }

    .filter-color input[type=checkbox]{
        display: none;
    }
    .filter-color .checkbox{
        display: inline-block;
        margin: 0 15px 0 0;
    }

    .filter-color .checkbox label{
        padding:0;
        margin:0;
        display: inline-block;
        background: transparent;
        border: 2px solid #eaeaea;
        height: 30px;
        width: 30px;
        text-align: center;
        line-height: 28px;
        text-transform: capitalize;
        transition: all 0.4s ease-out;
    }
    .filter-color .checkbox label span{
        display: none;
    }

    .filter-color  .checkbox label:hover, .filter-color  .checkbox input:checked + label {
        border-color: #1e1e1e;
    }*/




</style>
@endpush