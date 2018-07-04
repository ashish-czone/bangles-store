@extends('layouts.app')
@section('content')

    <h1>{{!isset($model)?'Add':'Edit'}} Product</h1>

    {!! BsForm::open([
    'url' => isset($model)?'/admin/catalog/products/update/'.$model->getKey():'/admin/catalog/products/save',
    'method' => 'POST',
    'model' => isset($model)?$model:\Request::old(),
    'files' => true
    ]) !!}

        <div class="row" id="product-form">
            <div class="col-md-8">
                <div class="panel panel-default">
                    <div class="panel-body">
                        {!! BsForm::text('title', ['html' => 'Title <span class="required text-danger">*</span>']) !!}
                        {!! BsForm::select('status', 'Status', $status) !!}
                        {!! BsForm::text('sku', 'SKU (Stock Keeping Unit)', null, ['v-model' => 'product.sku']) !!}
                        {!! BsForm::editor('description', null, null, ['id' => 'product-description']) !!}
                        {!! BsForm::text('product_type') !!}
                        {!! BsForm::text('vendor') !!}
                    </div>

                </div>
                <div class="panel panel-default clearfix">
                    <div class="panel-body">
                        {!! BsForm::fileupload('images', 'Gallery', isset($model)?$model->images:NULL, [
        'id' => 'product-images',
        'multiple' => true,
        'alt' => true,
        'initiateVue'   =>  false
        ],
        route('media.upload', [
                'guard' => config('auth.defaults.guard'),
                'uploadable_type' => 'products',
                'uploadable_id' => isset($model)?$model->id:NULL
                ]),
            url(config('auth.defaults.guard').'/media/media/delete'),
            ['type' => \Czone\ECommerce\Catalog\Models\Product::PRODUCT_IMAGE_TYPE_GALLERY,
             'media_type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE]) !!}

                    </div>

                </div>
                <div :class="(permutations.length == 0 && variants.length == 0)?'':'hidden'">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    {!! BsForm::text('price', ['html' => 'Price <span class="required text-danger" style="font-size:14px">*</span>'], null, ['prefix' => BsForm::addonText('Rs.'), 'v-model' => 'product.price']) !!}
                                </div>
                                <div class="col-md-6">
                                    {!! BsForm::text('compare_at_price', 'Compare At Price', null, ['prefix' => BsForm::addonText('Rs.')]) !!}
                                </div>
                                <div class="col-md-6">
                                    {!! BsForm::select('tax_class_id', 'Tax Class', $taxClasses->pluck('title', 'id'), null, ['placeholder' => 'Select']) !!}
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="panel panel-default">
                        <div class="panel-body">

                            <div class="row">
                                <div class="col-md-12">
                                    <h3>Shipping</h3>
                                    {!! BsForm::checkbox('requires_shipping', 'Requires Shipping?') !!}
                                    {!! BsForm::text('weight', 'Weight', null, ['suffix' => BsForm::addonSelect('weight_unit', array_combine(['kg', 'g', 'oz', 'lb'], ['kg', 'g', 'oz', 'lb']))]) !!}
                                </div>


                            </div>
                        </div>

                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-body">
                        <div :class="(variants.length != 0)?'':'hidden'">
                            <div style="display: flex">
                                <h3 style="flex: 1 1 auto">Variants</h3>
                                @if(isset($model))
                                    <a class="btn btn-default" href="{{url('/admin/catalog/product_variants/add?product_id='.$model->getKey())}}">Add Variant</a>
                                @endif
                            </div>
                            <hr/>
                            <template v-for="(variant, index) in variants">
                                <div class="row" data-name="container">
                                    <input type="hidden" :name="'variants['+index+'][id]'" :value="variant.id"/>
                                    <input type="hidden" :name="'variants['+index+'][type]'" value="">
                                    <input type="checkbox" :name="'variants['+index+'][type]'" v-on:click="setDefaultVariant(index)" :checked="variant.type?true:false" title="set default" :value="variant.type">

                                    <div class="col-md-3">
                                        <template v-for="(value, index1) in variant.attributeValuesRef">
                                            <input type="hidden" :name="'variants['+index+'][attributeValuesRef]['+index1+'][id]'" :value="value.id">
                                            <input type="hidden" :name="'variants['+index+'][attributeValuesRef]['+index1+'][attribute_value_id]'" :value="value.attribute_value_id">
                                            @{{value.attributeValue.title}}
                                        </template>
                                    </div>
                                    <div class="col-md-3">
                                        <input addon="Rs." type="number" required :name="'variants['+index+'][price]'" :value="variant.price" placeholder="Price" noLabel/>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" :name="'variants['+index+'][sku]'" :value="variant.sku" placeholder="SKU"/>
                                    </div>
                                    <div class="col-md-3">
                                        <a class="btn btn-default" :href="'{{url('/admin/catalog/product_variants/edit')}}/'+variant.id">Edit</a>
                                        <a class="btn btn-default" v-on:click="deleteVariant('{{url('/admin/catalog/product_variants/delete')}}', variant, index)">Delete</a>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div :class="(variants.length == 0)?'':'d-none'">
                            <h3>Add Variants</h3>
                            @foreach($attributes as $idx => $attribute)
                                @php
                                    if(!isset($vueAttributes)){
                                        $vueAttributes = [];
                                    }
                                    $vueAttributes['$'.$attribute->id] = old('attributes['.$attribute->id.']', []);
                                @endphp
                                {!! BsForm::checkboxes('attributes['.$attribute->id.'][]', $attribute->title, $attribute->attributeValues->pluck('title', 'id'), null, true, ['v-model' => 'attributes.$'.$attribute->id, 'v-on:change' => 'updateVariants']) !!}
                            @endforeach
                            <template v-for="(valuesArray, index) in permutations">
                                <div class="row" data-name="container">
                                    <input type="hidden" :name="'variants['+index+'][id]'" :value="getVariantByAttributes(valuesArray).id"/>
                                    <div class="col-md-3">
                                        <input type="checkbox" :name="'variants['+index+'][save]'" value="1" checked>

                                        <template v-for="(value, index1) in valuesArray">
                                            <input type="hidden" :name="'variants['+index+'][attributeValuesRef]['+index1+'][id]'" :value="getVariantByAttributes(valuesArray, value).id">
                                            <input type="hidden" :name="'variants['+index+'][attributeValuesRef]['+index1+'][attribute_value_id]'" :value="value">
                                            @{{getValueById(value).title}}
                                        </template>
                                    </div>
                                    <div class="col-md-3">
                                        <input addon="Rs." type="number" required :name="'variants['+index+'][price]'" :value="getVariantByAttributes(valuesArray).price || product.price" placeholder="Price" noLabel/>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" :name="'variants['+index+'][sku]'" :value="getVariantByAttributes(valuesArray).sku || buildsku(valuesArray)" placeholder="SKU"/>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>


                </div>
            </div>
            <div class="col-md-4">

                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4>Categories</h4>
                    </div>
                    <div class="panel-body">
                        {!! BsForm::checkboxes('categoriesRef[]', 'Categories', $categories,  isset($model)?$model->categoriesRef->pluck('product_category_id')->toArray():[]) !!}
                    </div>

                </div>

                <div class="panel panel-default">

                    <div class="panel-body">
                       {{-- {!! BsForm::text('tag', 'Tags', null, ['class' => "autocomplete form-control", 'data-source' => url('/admin/tags/tags/suggestions'), 'placeholder' => "tags"]) !!}--}}
                        {!! BsForm::select2('tag[]', 'Tags', array_combine($tags->pluck('title')->toArray(), $tags->pluck('title')->toArray()), isset($model)?$model->tags->pluck('title'):NULL, ['multiple' => true, 'tags'    =>  true, 'id' => 'tag-select'], ['tags'   =>  true]) !!}
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4>Search engine optimization(SEO)</h4>
                    </div>
                    <div class="panel-body">
                        {!! BsForm::text('metafields_title', 'Meta Title') !!}
                        {!! BsForm::textarea('metafields_description', 'Meta Description') !!}
                        {!! BsForm::textarea('metafields_keywords', 'Meta Keywords') !!}
                        {!! BsForm::fileupload('image', 'Featured', isset($model)?$model->image:NULL,
                        ['id' => 'product-image', 'alt' => true, 'initiateVue'   =>  false],
                        route('media.upload', [
                                'guard' => config('auth.defaults.guard'),
                                'uploadable_type' => 'products',
                                'uploadable_id' => isset($model)?$model->id:NULL
                                ]),
                        url(config('auth.defaults.guard').'/media/media/delete'),
                        ['type' => \Czone\ECommerce\Catalog\Models\Product::PRODUCT_IMAGE_TYPE_FEATURED, 'media_type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE])
                        !!}
                    </div>

                </div>
            </div>
        </div>

        {!! BsForm::submit('Save', ['class' => 'btn btn-primary m-t-20']) !!}
    {!! BsForm::close() !!}
@endsection

@push('script')

<script>

    //Below code is to create a cartesian product of two or more arrays
    //Uses spread operator, no third party library dependencies
    const f = (a, b) => [].concat(...a.map(d => b.map(e => [].concat(d, e))));
    const cartesian = (a, b, ...c) => (b ? cartesian(f(a, b), ...c) : a);
    new Vue({
        el:"#product-form",
        data:{
            variants: @if(isset($model)) @json($model->variants) @else [] @endif,
            attributes: @json(isset($vueAttributes)?$vueAttributes:(object)[]),
            attributesObj:@json($attributes->pluck('attributeValues')->flatten()),
            permutations: [],
            product: @json(isset($model)?$model:\Request::old()),
            defaultVariantValue: '{{\Czone\ECommerce\Catalog\Models\ProductVariant::VARIANT_TYPE_DEFAULT}}',
            //normalVariantValue: '{{\Czone\ECommerce\Catalog\Models\ProductVariant::VARIANT_TYPE_NORMAL}}'
        },
        mounted(){
            if(this.variants.length === 0){
                this.updateVariants();
            }
        },
        methods:{
            setDefaultVariant: function(index){
                for(idx in this.variants)
                {
                    if(idx!=index)
                    {
                        this.variants[idx]['type'] = ''
                    }else{
                        this.variants[idx]['type'] = this.defaultVariantValue
                    }

                }
            },
            deleteVariant: function (url, variant, index) {
                var _this = this;
                confirmationPromise().then(function () {
                      $.post(url+'/'+variant.id, function (data) {
                            _this.variants.splice(index, 1);
                      })

                })
            },

            updateVariants: function () {
                let values = [];
                for(var i in this.attributes){
                    values.push(this.attributes[i]);
                }
                if(values.length > 0){
                    this.permutations = cartesian(...values);
                }

            },
            getValueById(id){
                return _.find(this.attributesObj, function(o) { return o.id == id; }) || {};
            },
            getVariantByAttributes(valueArray, attribute_value_id){
                let variant = _.find(this.variants, function(o) { return o.values.sort().join('-') == valueArray.sort().join('-'); });
                if(!attribute_value_id){
                    return variant || {};
                }
                if(attribute_value_id && variant){
                    return _.find(variant.attributeValuesRef, function (o) {
                        return o.attribute_value_id == attribute_value_id;
                    }) || {};
                }
                return {};
            },
            buildsku: function (valueArray) {
                let attrValues = _.filter(this.attributesObj, function(o) { return valueArray.indexOf(o.id.toString()) !== -1; });
                let sku = [];
                _.each(attrValues, function (value) {
                    sku.push(value.title);
                })
                return this.product.sku? this.product.sku+'-'+sku.join('-'):'';
            }
        }
    })

</script>
@endpush