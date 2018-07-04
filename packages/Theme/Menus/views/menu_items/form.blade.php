@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} {{$model->title}} Item</h3>

            {!! BsForm::open(['url' => '/admin/menus/menu_items/save',
              'model' => isset($model)?$model:null,
              'method'=> 'POST',
              'onSubmit' => 'return menuFormSubmit(this)'

              ]) !!}

            <div id="app" class="row">

                <div class="col-md-4">
                    <div id="accordion">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button type="button" class="btn btn-link" data-toggle="collapse" data-target="#pages" aria-expanded="true" aria-controls="collapseOne">
                                        Pages
                                    </button>
                                </h5>
                            </div>

                            <div id="pages" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="form-group ">
                                        <div id="page-items">
                                            @foreach(\Czone\Cms\Models\Page::pluck('title', 'slug') as $key=>$item)
                                                <div class="checkbox">
                                                    <label>
                                                        <input data-title="{{$item}}" data-route="page.view" data-params='@json(['page' => $key])' data-type="pages" name="pages[]" type="checkbox" value="{{$key}}">{{$item}}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <button data-multiple="true" data-element="" type="button" class="btn btn-primary add-to-menu pull-right" onclick="addToMenu('[name=\'pages[]\']:checked')">Add to Menu</button>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button type="button" class="btn btn-link collapsed" data-toggle="collapse" data-target="#categories" aria-expanded="false" aria-controls="collapseTwo">
                                        Categories
                                    </button>
                                </h5>
                            </div>
                            <div id="categories" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                <div class="card-body">

                                    <div class="form-group ">
                                        <div id="category-items">
                                            @foreach(\Czone\ECommerce\Catalog\Models\ProductCategory::pluck('title', 'slug') as $key=>$item)
                                                <div class="checkbox">
                                                    <label>
                                                        <input data-title="{{$item}}" data-route="category.view" data-params='@json(['category' => $key])' data-type="categories" name="categories[]" type="checkbox" value="{{$key}}">{{$item}}
                                                    </label>

                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <button onclick="addToMenu('[name=\'categories[]\']:checked')" type="button" class="btn btn-primary add-to-menu pull-right">Add to Menu</button>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingThree">
                                <h5 class="mb-0">
                                    <button type="button" class="btn btn-link collapsed" data-toggle="collapse" data-target="#custom-link" aria-expanded="false" aria-controls="collapseThree">
                                        Custom Link
                                    </button>
                                </h5>
                            </div>
                            <div id="custom-link" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                                <div class="card-body">
                                    <div id="link-container">
                                        {!! BsForm::text(null, 'Link Text', NULL, ['id' => 'custom-title'])  !!}
                                        {!! BsForm::text(null, 'URL', NULL, ['id' => 'custom-route']) !!}

                                    </div>
                                    <button onclick="addToMenuCustom(document.getElementById('custom-title').value, document.getElementById('custom-route').value)" data-element="#custom_data" data-multiple="false" type="button" class="btn btn-primary add-to-menu pull-right">Add to Menu</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    {!! BsForm::submit('Submit') !!}
                    <div class="dd" id="nestable"></div>
                </div>

            </div>


            {!! BsForm::close() !!}

        </div>
    </div>

@endsection

@push('style')
    <link type="text/css" rel="stylesheet" href="{{asset('js/nestable/style.nestable.css')}}" />
@endpush

@push('script')
<script src="{{asset('js/nestable/jquery.nestable.js')}}"></script>
<script>

    $('#nestable').nestable({
        json: '{!! $model->menuItems  !!}',
        maxDepth: 3,
        contentCallback: function (item) {
            return '<span>'+item.title+'</span><button type="button" class="dd-nodrag" style="float: right;" onclick="removeItem(this)">Remove</button> ';
        }
    });

    function removeItem(ele) {
        $('#nestable').nestable('removeItem', ele.closest('li'));
    }

    function addToMenuCustom(title, route) {
        var data = {
            title: title,
            route: route,
            params: '',
            type: 'custom',
            menu_id: {{ Request::input('menu_id')}}
        }

        $('#nestable').nestable('add', data);
    }

    function addToMenu(selector) {
               $(selector).each(function (index, item) {
                   var data = {
                       title: $(item).attr('data-title'),
                       route: $(item).attr('data-route'),
                       params: $(item).data('params'),
                       type: $(item).attr('data-type'),
                       menu_id: {{ Request::input('menu_id')}}

                   }
                   $('#nestable').nestable('add', data);
               })
    }

    function menuFormSubmit(element)
    {
        var data=  {
            menu_id: {{Request::input('menu_id')}},
            menuItems: $('#nestable').nestable('serialize')
        }

        $.post(element.action, data, function (response) {
            toastr.success('Your data has been saved', 'Success');
        }).fail(function (e) {
            toastr.error('Your data could not be saved', 'Error');
        })

        return false
    }


    //# sourceURL=menu.js
</script>
@endpush