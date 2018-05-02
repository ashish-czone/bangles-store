@if($attribute && $errors->has($attribute))
    <span class="help-block req">{{$errors->first($attribute)}}</span>
@endif