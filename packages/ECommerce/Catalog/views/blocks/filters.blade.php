<div class="product-filters">
    <form id="form-filters">
        @if(config('catalog.show_category_filter'))
    <section>
    @php
        $categories = \Czone\ECommerce\Catalog\Models\ProductCategory::getRecursiveChildrenFromCollection();
    @endphp
    <a href="#categoryFilters" data-toggle="collapse" aria-expanded="true" class="product-filter-link">
        Categories
    </a>
    <ul id="categoryFilters" class="product-filter-content">
        @foreach($categories as $category)
            <li class="{{Request::route('category')->slug==$category->slug?'active':''}}"><i class="fa fa-angle-right"></i>
                @if(Request::route('category')->slug!=$category->slug)
                    <a href="{{route('category.view', [$category->slug])}}">{{$category->title}}</a>
                @else
                    <span class="active">{{$category->title}}</span>
                @endif
                @if(!$category->children->isEmpty())
                <ul>
                        @foreach($category->children as $child)
                            <li class="p-l-20 {{Request::route('category')->slug==$child->slug?'active':''}}"><i class="fa fa-angle-right"></i>
                                @if(Request::route('category')->slug!=$child->slug)
                                    <a href="{{route('category.view', [$child->slug])}}">{{$child->title}}</a>
                                @else
                                    <span class="active">{{$child->title}}</span>
                                @endif
                            </li>
                        @endforeach
                </ul>
                @endif
            </li>
        @endforeach
    </ul>
    </section>
        @endif
    <section>
        <a href="#priceFilters" data-toggle="collapse" aria-expanded="true" class="product-filter-link">
            Price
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
        </a>
        <ul id="priceFilters" class="product-filter-content collapse in">
            <li>
                {!! BsForm::checkboxes2('price_range[]', null, $stepsArray, Request::input('price_range'),
                false,
                ['onChange' => 'this.form.submit()']
                ) !!}
            </li>
        </ul>
    </section>
        @component('attributes::elements.filters')
            @endcomponent
        @if(\Request::input('sortBy'))
            <input type="hidden" name="sortBy" value="{{\Request::input('sortBy')}}"/>
        @endif
        @if(\Request::input('sortDir'))
            <input type="hidden" name="sortDir" value="{{\Request::input('sortDir')}}"/>
        @endif
    </form>
</div>