@extends('layouts.app')
@section('content')
<div class="row">

    <div class="col-md-2">
        @php $survey_id = isset($model)?$model->survey_id:Request::input('survey_id') @endphp
        {!! BsForm::open(['url' => '/admin/surveys/surveys/update/'.$survey_id]) !!}
            @if(isset($model))
                <a href="{{url('admin/surveys/survey_categories/add?survey_id='.$model->survey_id)}}">Add Category</a>
            @endif
            <ul id="sortable" class="list-group">
                @foreach($surveyCategories as $key=>$surveyCategory)
                    <li class="list-group-item">
                        <input type="hidden" name="surveyCategories[][id]" value="{{$surveyCategory->id}}">
                        <a href="{{url('admin/surveys/survey_categories/edit/'.$surveyCategory->id)}}">{{$surveyCategory->category->name}}
                        </a>

                        <a class="delete-link" href="{{url('admin/surveys/survey_categories/delete/'.$surveyCategory->id)}}" data-url="{{url('admin/surveys/survey_categories/delete/'.$surveyCategory->id)}}">
                            <i class="fa fa-trash-o pull-right"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        @if(!$surveyCategories->isEmpty())
            <button type="submit" class="btn btn-primary">Submit</button>
        @endif
        {!! BsForm::close()     !!}
    </div>

    <div class="col-md-10">
        <h1>{{!isset($model)?'Add':'Edit'}} Survey Category</h1>
        {!! BsForm::open([
        'id' => 'surveyForm',
        'url' => (isset($model)?'/admin/surveys/survey_categories/update/'.$model->getKey():'/admin/surveys/survey_categories/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null,
        ]) !!}

        {!! \BsForm::hidden('survey_id') !!}
        <div class="form-group  @if($errors->has('survey_id')){{'has-error'}}@endif">
            @if($errors->has('survey_id'))
                <span class="invalid-feedback">{{$errors->first('survey_id')}}</span>
            @endif
        </div>

        @if(isset($model))

            <h4>{{$model->category->name}}</h4>

            {!! BsForm::hidden('category_id', null) !!}

                <hr/>
            <div>
                <h4>Category Questions</h4>
                <ul class="list-group">
                    <li v-for="(question, index) in categoryQuestions" class="list-group-item">@{{ question.description }}<i class="fa fa-plus pull-right" v-on:click="addSurveyQuestion(index)"></i>
                    </li>
                    <li v-if="categoryQuestions.length==0" class="list-group-item">No Questions Found</li>
                </ul>

            </div>

            {{-- below code is for validation --}}
            <div class="form-group  @if($errors->has('surveyQuestions')){{'has-error'}}@endif">
                @if($errors->has('surveyQuestions'))
                    <span class="invalid-feedback">{{$errors->first('surveyQuestions')}}</span>
                @endif

                @if($errors->has('surveyQuestions.*.question_id'))
                    <span class="invalid-feedback">{{$errors->first('surveyQuestions.*.question_id')}}</span>
                @endif
            </div>
            <hr/>
            <div>
                <h4>Survey Questions</h4>
                <ul id="sortable-survey" class="list-group">
                    <li v-for="(surveyQuestion, index) in surveyQuestions" class="list-group-item">@{{ surveyQuestion.question.description }}<i v-on:click="removeSurveyQuestion(index)" class="fa fa-trash-o pull-right"></i>
                        <input type="hidden" :name="'surveyQuestions['+index+'][id]'" :value="surveyQuestion.id">
                        <input type="hidden" :name="'surveyQuestions['+index+'][question_id]'" :value="surveyQuestion.question_id" />
                        <input type="hidden" :name="'surveyQuestions['+index+'][question][description]'" :value="surveyQuestion.question.description" />
                    </li>

                    <li v-if="surveyQuestions.length==0" class="list-group-item">Select Above Questions To Add</li>
                </ul>

            </div>
        @else

            {!! BsForm::select('category_id', 'Survey Category', config('surveys.categoryClass')::pluck('name', 'id'), null, ['data-url' => url('/admin/questionnaire/questions/filterQuestions'), 'placeholder'    =>  'Select category']) !!}

        @endif

        {!! BsForm::submit('Submit') !!}
        {!! BsForm::close() !!}
    </div>


</div>
@endsection
@push('style')
<style>
    #sortable li div.handle:hover
    {
        cursor: move;
    }
    #sortable-survey li:hover
    {
        cursor: move;
    }
</style>
@endpush

@push('script')
<script>

    function deleteCategory(ele) {
        var url = $(ele).data('url')
        $.post(url, {}, function(data){
            window.location = data
        }).fail(function (error) {
            console.log(error)
        })
    }

    $( function() {
        $( "#sortable" ).sortable({
            revert: true,
            update: function(event, ui) {

            }
        });

        $( "#sortable" ).disableSelection();

        $( "#sortable-survey" ).sortable({
            revert: true,
            update: function(event, ui) {

            }
        });

        $( "#sortable-survey" ).disableSelection();
    } );
    //# sourceURL=survey_category_form123.js
</script>
@endpush

@push('script')

@php
    $filtered = [];
    if(isset($model))
    {
        $filtered = $model->category->questions->filter(function ($value, $key) use($model){
            return !$model->surveyQuestions->pluck('question')->contains($value);
           });

           $filtered = $filtered->values()->toArray();
    }

@endphp

    <script>
        var vm = new Vue({
            el: '#surveyForm',
            data: {
                surveyQuestions: {!!  isset($model)?$model->surveyQuestions:(!empty(old('surveyQuestions'))?json_encode(old('surveyQuestions')):'[]') !!},
                categoryQuestions: @json($filtered)
            },
            methods: {



                addSurveyQuestion: function (index) {
                    var question =  this.categoryQuestions[index]
                    this.surveyQuestions.push({
                            question:question,
                            question_id: question.id
                    });

                    this.removeCategoryQuestion(index)
                },

                addCategoryQuestion: function (index) {
                    var surveyQuestion =  this.surveyQuestions[index]
                    this.categoryQuestions.push(surveyQuestion.question);
                },

                removeSurveyQuestion: function(index){
                    this.addCategoryQuestion(index)
                    this.surveyQuestions.splice(index,1)

                },

                removeCategoryQuestion: function(index){
                    this.categoryQuestions.splice(index,1)
                },
                onSubmit: function () {
                    $.post(this.$el.action, $(this.$el).serialize(), function (response) {
                        alert(response);
                    })
                }
            }
        })


        //# sourceURL=survey_category_form.js

    </script>
@endpush