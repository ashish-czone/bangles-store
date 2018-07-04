@extends('layouts.app')
@section('content')
    <h1>{{!isset($model)?'Add':'Edit'}} Category</h1>
    <div class="panel panel-default">
        <div class="panel-body">
            {!! BsForm::open([
                'url' => (isset($model)?'/admin/catalog/product_categories/update/'.$model->getKey():'/admin/catalog/product_categories/save'),
                'method' => 'POST',
                'model' => isset($model)?$model:\Request::old(),
                'files' => true
            ]) !!}
            {!! BsForm::text('title') !!}
            {!! BsForm::select('status', 'Status', \Czone\ECommerce\Catalog\Models\ProductCategory::getStatusOptions()) !!}
            {!! BsForm::select('parent_id', 'Parent', $categories->pluck('title', 'id'), null, ['placeholder' => 'Parent'], isset($categoryOptionAttributes)?$categoryOptionAttributes: []) !!}

            {!! BsForm::fileupload('category_image', 'Category Image', isset($model) ? $model->category_image : NULL,
        [
            'id' => 'category-image',
            'multiple' => false,

         ],
         route('media.upload', [
                'guard' => config('auth.defaults.guard'),
                'uploadable_type' => 'product_categories',
                'uploadable_id' => isset($model) ? $model->id : NULL
                ]),
            url('admin/media/media/delete'),
            ['type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE,
            'media_type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE
            ]
            ) !!}
            <span class="text-warning" style="margin-bottom: 15px">Image dimension must be 1170 x 420</span>

            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection