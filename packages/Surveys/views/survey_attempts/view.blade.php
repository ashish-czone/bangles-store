@extends('layouts.app')

@section('content')
    {!! BsForm::open(['id' => 'survey-attempt-form', 'url' => config('auth.defaults.guard').'/surveys/survey_attempts/saveAnswers/'.$surveyAttempt->id, 'method' => 'POST']) !!}

    <table class="table table-md table-bordered">
    @foreach($surveyAttempt->survey->surveyCategories as $surveyCategory)
        <tr class="category-row">
            <td>
                <div>{{ $loop->iteration }}. {{$surveyCategory->category->name}}</div>
            </td>
        </tr>

        @foreach($surveyCategory->surveyQuestions as $surveyQuestion)
            <tr>
                <td>
                    <div>{{ $loop->iteration }}. {{$surveyQuestion->question->description}}</div>

                    @if(!empty($surveyQuestion->question->questionAnswers))

                        {!! BsForm::radios('surveyAttemptAnswers['.$surveyQuestion->id.'][question_answer_id]', 'Answers', $surveyQuestion->question->questionAnswers->pluck('description', 'id'), isset($surveyAttemptAnswers[$surveyQuestion->id])?$surveyAttemptAnswers[$surveyQuestion->id]->question_answer_id:null) !!}
                        {!! BsForm::hidden('surveyAttemptAnswers['.$surveyQuestion->id.'][survey_question_id]', $surveyQuestion->id) !!}
                        {!! BsForm::hidden('surveyAttemptAnswers['.$surveyQuestion->id.'][survey_attempt_id]', $surveyAttempt->id) !!}

                        {!! BsForm::textarea('surveyAttemptAnswers['.$surveyQuestion->id.'][comment]', 'Comment', isset($surveyAttemptAnswers[$surveyQuestion->id])?$surveyAttemptAnswers[$surveyQuestion->id]->comment:NULL, ['rows' => 2]) !!}

                        {!! BsForm::fileupload('surveyAttemptAnswers['.$surveyQuestion->id.'][images]', 'Images', isset($surveyAttemptAnswers[$surveyQuestion->id])?$surveyAttemptAnswers[$surveyQuestion->id]->images:[],
                            [
                                'id' => 'surveyAttemptAnswers-'.$surveyQuestion->id.'-images',
                                'multiple' => true
                            ],
                            route('media.upload', [
                                'guard' => config('auth.defaults.guard'),
                                'uploadable_type' => null,
                                'uploadable_id' => null
                                ]),
                            url(config('auth.defaults.guard').'/media/media/delete')) !!}
                    @endif
                </td>
            </tr>
        @endforeach

    @endforeach
    </table>
    <div>
        <h3>Additional Files:</h3>
    {!! BsForm::fileupload('images', 'Images', $surveyAttempt->images,
        [
            'id' => 'surveyImages',
            'multiple' => true
         ],
         route('media.upload', [
                'guard' => config('auth.defaults.guard'),
                'uploadable_type' => 'survey_attempts',
                'uploadable_id' => $surveyAttempt->id
                ]),
            url(config('auth.defaults.guard').'/media/media/delete'),
            ['type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE]
            ) !!}

    {!! BsForm::fileupload('videos', 'Videos', $surveyAttempt->videos,
    [
        'id' => 'surveyVideos',
        'multiple' => true
        ],
        route('media.upload', [
                'guard' => config('auth.defaults.guard'),
                'uploadable_type' => 'survey_attempts',
                'uploadable_id' => $surveyAttempt->id
                ]),
            url(config('auth.defaults.guard').'/media/media/delete'),
            ['type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_VIDEO]
        ) !!}
    {!! BsForm::fileupload('audios', 'Audios', $surveyAttempt->audios,
    [
        'id' => 'surveyAudios',
        'multiple' => true
        ],
        route('media.upload', [
                'guard' => config('auth.defaults.guard'),
                'uploadable_type' => 'survey_attempts',
                'uploadable_id' => $surveyAttempt->id
                ]),
            url(config('auth.defaults.guard').'/media/media/delete'),
            ['type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_AUDIO]
            ) !!}

        {!! BsForm::editor('notes', 'Notes', $surveyAttempt->notes, ['id' => 'notes']) !!}
        {!! BsForm::dateTimePicker('submitted_at', 'Survey Date', $surveyAttempt->submitted_at, ['id' => 'survey_date']) !!}
    </div>
    @if($surveyAttempt->status !== \Czone\Surveys\Models\SurveyAttempt::STATUS_ACCEPTED)
    <div class="dis-flex">
        {!! BsForm::button('Submit', ['onclick' => 'onSubmitted(this)']) !!}
        &nbsp;{!! BsForm::submit('Draft', ['name' => 'saveas', 'class' => 'btn btn-secondary']) !!}
    </div>
    @endif
    {!! BsForm::close() !!}
@endsection

@push('script')
<script>
    $(function () {

        var form = $('#survey-attempt-form');

        function saveData() {
            $.post(form.attr('action'), form.serialize()+'&saveas=draft')
                .done(function (data) {
                    toastr.success('Your data has been auto saved', 'Success');
                })
                .fail(function () {
                    toastr.error('Your data could not be auto saved', 'Error');
                })
            ;
        }


        setInterval(saveData, 5*60*1000);



    })

    function onSubmitted(btn){
        confirmationPromise().then(function () {
            btn.form.submit();
        })
    }

</script>
@endpush

@push('style')
<style>
    .category-row{
        background-color: #ebcccc!important;
        font-size: 1.1rem;
        font-weight: 600;
    }
</style>
@endpush