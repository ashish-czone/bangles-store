@extends('layouts.app')
@section('content')
    @if(isset($model))
    <h1>Edit Variant {{$model->attributeValues->pluck('title')->implode(' x ')}}</h1>
    @else
    <h1>Add Variant</h1>
    @endif
    <div class="row">

        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div>
                        @if(isset($model))
                            <div>
                                <div>
                                    <img width="150" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($model->product->image?$model->product->image->file_thumbnails['SMALL']:NULL)}}"/>
                                </div>
                                <div>{{$model->product->title}}</div>
                                <div>Variants: {{$model->product->variants->count()}}</div>
                                <div><a href="{{url('/admin/catalog/products/edit/'.$model->product_id)}}">Back to product</a></div>
                            </div>
                        @else
                            <div>
                                <div>
                                    <img width="150" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['SMALL']:NULL)}}"/>
                                </div>

                                <div>{{$product->title}}</div>
                                <div> Variants: {{$product->variants->count()}}</div>
                                <div><a href="{{url('/admin/catalog/products/edit/'.$product->id)}}">Back to product</a></div>

                            </div>
                        @endif

                    </div>

                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-body">
                    <div>
                        <h3>Variants</h3>
                        <ul>
                            @foreach(isset($model)?$model->product->variants:$product->variants as $variant)
                                <li class="@if(isset($model) && $variant->id==$model->id){{'active'}}@endif">
                                        <span>
                                            <a href="{{url('/admin/catalog/product_variants/edit/'.$variant->id)}}">{{$variant->title}} {{$variant->attributeValues->pluck('title')->implode(' x ')}}
                                            </a>
                                        </span>
                                    </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            {!! BsForm::open([
   'url' => (isset($model)?url('/admin/catalog/product_variants/update/'.$model->getKey()): url('/admin/catalog/product_variants/save')),
   'method' => 'POST',
   'model' => (isset($model) && !Request::old())?$model:null,
   ]) !!}
            <div class="panel panel-default">
                <div class="panel-body">
                    <div>
                        @if(isset($model))
                        <img width="150" id="main-image" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($model->image?$model->image->file_thumbnails['SMALL']:null)}}"/>

                        @else
                            <img width="150" id="new-variant-image" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}"/>
                            {!! BsForm::hidden('product_image_id', null, ['id' => 'product-image-id']) !!}
                            {!! BsForm::hidden('product_id', $product->id) !!}
                        @endif

                            <div><button type="button" class="btn btn-info" onclick="openPopup();">Select Image</button></div>

                            {!! BsForm::text('title') !!}

                        @foreach($attributes as $key => $attribute)
                            <span>
                                {!! BsForm::select("attributeValuesRef[$key][attribute_value_id]", $attribute->title, $attribute->attributeValues->pluck('title', 'id'), null, ['placeholder' => 'Select']) !!}
                            </span>
                        @endforeach

                        {!! BsForm::text('sku', 'SKU (Stock Keeping Unit)', null) !!}

                    </div>

                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-body">
                    <div>
                    <div class="col-md-6">
                        {!! BsForm::text('price', 'Price', null, ['prefix' => BsForm::addonText('Rs.')]) !!}
                    </div>
                    <div class="col-md-6">
                        {!! BsForm::text('compare_at_price', 'Compare At Price', null, ['prefix' => BsForm::addonText('Rs.')]) !!}
                    </div>
                    <div class="col-md-6">
                        {{--{!! BsForm::checkbox('taxable', 'Is Taxable?') !!}--}}
                        {!! BsForm::select('tax_class_id', 'Tax Class', $taxClasses->pluck('title', 'id'), null, ['placeholder' => 'Select']) !!}
                    </div>
                </div>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Shipping</h3>
                    {!! BsForm::checkbox('requires_shipping', 'Requires Shipping?') !!}
                    <div>

                        {!! BsForm::text('weight', 'Weight', null, ['suffix' => BsForm::addonSelect('weight_unit', ['kg', 'g', 'oz', 'lb'])]) !!}
                    </div>
                </div>
            </div>
            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>


    <div id="images-modal" :class="showSuggestions?'ui-modal-wrapper':'d-none'">
        <div class="ui-modal-background"></div>
        <div class="ui-modal-contents">
            <div class="ui-modal">
                <div class="ui-modal-header">
                    <div class="ui-modal-header-title">Select Products</div>
                    <div><a class="fa fa-close" href="javascript:void(0)" v-on:click="showSuggestions=false"></a></div>
                </div>
                <div class="ui-modal-body">
                    @foreach(isset($model)?$model->product->images:$product->images as $image)
                        @if(!$image)
                            @continue
                        @endif
                        <img v-on:click="setImage({{$image->id}}, '{{$image->file_thumbnails['SMALL']}}')" src="{{$image->file_thumbnails['SMALL']}}"/>
                    @endforeach
                </div>
                <div class="ui-modal-footer">
                    <button class="btn btn-default" type="button" v-on:click="showSuggestions=false">Cancel</button>
                    <button class="btn btn-primary" type="button" v-on:click="updateImage();">Set</button>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('script')
<script>
    var vm_images_modal = new Vue({
        el:'#images-modal',
        data: {
            showSuggestions: false,
            imageId: null,
            imageUrl:'{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}'
        },
        methods: {
            setImage: function (id, url) {
                console.log(id, url)
                this.imageId = id;
                this.imageUrl = url;
            },
            updateImage: function () {
                var _this = this;

                @if(isset($model))
                $.post('{{url('/admin/catalog/product_variants/setimage/'.$model->id)}}'+'/'+this.imageId, function (data) {
                    _this.showSuggestions = false;
                    $('#main-image').attr('src', data.file_thumbnails['SMALL']);
                })
                @else
                    _this.showSuggestions = false;
                    $('#product-image-id').val(this.imageId)
                $('#new-variant-image').attr('src', this.imageUrl);
                @endif
            }
        }
    })
    function openPopup() {
        vm_images_modal.showSuggestions = true;
    }
</script>
@endpush