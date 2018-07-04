@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} Testimonial</h3>

            {!! BsForm::open(['url' => isset($model)?'/admin/testimonials/testimonials/update/'.$model->id:'/admin/testimonials/testimonials/save',
            'model' => isset($model)?$model:null,
            'method'=> 'POST',
            'files' =>  true

            ]) !!}

            {!! BsForm::text('testimonial_name', 'Name') !!}

            {!! BsForm::fileupload('image', 'Image', isset($model)?$model->image:null, ['id' => 'testimonial-image'], route('media.upload', [
                                        'guard' => config('auth.defaults.guard'),
                                        'uploadable_type' => app(\Czone\Theme\Testimonials\Models\Testimonial::class)->getTable(),
                                        'uploadable_id' => isset($model)?$model->id:NULL
                                        ]),
                                url(config('auth.defaults.guard').'/media/media/delete'),['media_type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE])!!}


            {!! BsForm::textarea('testimonial_text', 'Text') !!}
            {!! BsForm::select('status', 'Status',  \Czone\Theme\Testimonials\Models\Testimonial::getStatusOptions()) !!}
            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection