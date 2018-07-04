<div class="product-sorting-wrapper">
        <div>Sort By:
                <select onchange="setLocation(this.options[this.selectedIndex].getAttribute('data-url'))">
                        @foreach([
                        [
                        'sortBy' => 'price',
                        'sortDir' => 'asc',
                        'title' => 'Price Low To High'
                        ],
                        [
                        'sortBy' => 'price',
                        'sortDir' => 'desc',
                        'title' => 'Price High To Low'
                        ],
                        [
                        'sortBy' => 'created_at',
                        'sortDir' => 'desc',
                        'title' => 'New Arrivals'
                        ]
                        ] as $order)
                                <option
                                        @if(\Request::input('sortBy') == $order['sortBy'] && \Request::input('sortDir') == $order['sortDir'])
                                        selected
                                        @endif
                                        data-url="{{url_merge(['sortBy' => $order['sortBy'], 'sortDir' => $order['sortDir']])}}">{{$order['title']}}</option>
                        @endforeach
                </select>
        </div>


</div>