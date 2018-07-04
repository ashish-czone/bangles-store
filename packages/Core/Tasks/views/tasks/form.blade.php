@extends('layouts.app')
@section('content')
<div class="panel panel-default">
    <div class="panel-body">
        <h1>{{!isset($model)?'Add':'Edit'}} Task</h1>
        {!! BsForm::open([
        'url' => (isset($model)?'/admin/tasks/tasks/update/'.$model->getKey():'/admin/tasks/tasks/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}
        {!! \BsForm::text('title') !!}
        {!! BsForm::editor('description', 'Description', NULL, ['id'    =>  'task-description']) !!}
        {!! BsForm::select('priority', 'Priority', \Czone\Core\Tasks\Models\Task::getPriorityOptions()) !!}
        {!! BsForm::select2('assignees[]', 'Assignees',  \Czone\Core\Users\Models\User::where('status', \Czone\Core\Users\Models\User::STATUS_ACTIVE)->pluck('name', 'id'), isset($model)?$model->assignees->pluck('user_id'):[], ['multiple' => true, 'id' => 'tasks-tag-select', 'tags'    =>  true], ['tags'    =>  true ]) !!}
        {!! BsForm::morphableSelect() !!}
        {!! BsForm::text('type') !!}
        {!! BsForm::date('due_date') !!}
        {!! BsForm::submit('Submit') !!}
        {!! BsForm::close() !!}
    </div>
</div>
@endsection