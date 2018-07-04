@extends('layouts.app')
@section('content')
<div class="panel panel-default">
    <div class="panel-body">
        <h1>{{!isset($model)?'Add':'Edit'}} Question</h1>
        {!! BsForm::open([
        'id' => 'questionForm',
        'url' => (isset($model)?'/admin/questionnaire/questions/update/'.$model->getKey():'/admin/questionnaire/questions/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null,
        /*'v-on:submit.prevent' => 'onSubmit()'*/
        ]) !!}
        <div>
            {!! BsForm::select('category_id', 'Choose Category', config('questionnaire.categoryClass')::pluck('name', 'id'), NULL, ['placeholder' => 'Select']) !!}

            {!! BsForm::text('description', 'Question') !!}
            <div>
                <label>Answers</label>
            </div>
            <ul id="sortable" class="list-group">
                <li class="list-group-item" v-for="(questionAnswer, index1) in question.questionAnswers" :data-eloquent-id="questionAnswer.id">
                    <div class="form-group handle">
                        <label :for="'questionAnswer_'+index1" class="control-label">Answer @{{ index1+1 }}<span v-on:click="removeAnswer(index1)">&nbsp;<i class="fa fa-trash-o"></i></span></label>
                        <div>
                            <input :id="'questionAnswer_'+index1" class="form-control" type="text" :name= "'questionAnswers['+index1+'][description]'" v-model="questionAnswer.description">
                        </div>

                    </div>
                    <div class="form-group">
                        <label :for="'questionScore_'+index1" class="control-label">Score</label>
                        <div>
                            <input :id="'questionScore_'+index1" class="form-control" type="number" :name="'questionAnswers['+index1+'][score]'" v-model="questionAnswer.score">
                        </div>
                    </div>
                </li>
            </ul>
            <div class="form-group  @if($errors->has('questionAnswers') || $errors->has('questionAnswers.*.description') || $errors->has('questionAnswers.*.score')){{'has-error'}}@endif">
                @if($errors->has('questionAnswers'))
                    <span class="invalid-feedback">{{$errors->first('questionAnswers')}}</span>
                @endif
                @if($errors->has('questionAnswers.*.description'))
                    <span class="invalid-feedback">{{$errors->first('questionAnswers.*.description')}}</span>
                @endif
                @if($errors->has('questionAnswers.*.score'))
                    <span class="invalid-feedback">{{$errors->first('questionAnswers.*.score')}}</span>
                @endif
            </div>

            <button type="button" v-on:click="addAnswer()">Add Answer<i class="fa fa-plus"></i></button>
        </div>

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
        </style>
    @endpush

    @push('script')
    <script>
        $( function() {
            $( "#sortable" ).sortable({
                revert: true,
                update: function(event, ui) {

                }
            });

            $( "#sortable" ).disableSelection();
        } );
    </script>
    @endpush


@push('script')
    <script>




        new Vue({
            el: '#questionForm',
            data: {
                question: {!! !empty(old('questionAnswers'))?'{questionAnswers:'.json_encode(old('questionAnswers')).'}':(isset($model)?$model:'{
                    questionAnswers: []
                }') !!}
            },
            methods: {

                addAnswer: function () {

                    this.question.questionAnswers.push({});

                },
                removeAnswer: function(index){
                  if(this.question.questionAnswers.length)
                  {
                      this.question.questionAnswers.splice(index,1)
                  }
                },
                onSubmit: function () {
                    $('#success').attr('hidden', true)
                    $('#failure').attr('hidden', true)

                    $.post(this.$el.action, $(this.$el).serialize(), function(response){
                       $('#success').removeAttr('hidden')
                    }).fail(function(){
                        $('#failure').removeAttr('hidden')
                    })
                }
            }
        })

        //# sourceURL = questionnaire.js
    </script>
@endpush