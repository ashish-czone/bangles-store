@php
$attributes = \Czone\Attributes\Models\Attribute::with('attributeValues')->get();
@endphp
@foreach($attributes as $attribute)
<section>
    <a href="#{{$attribute->id}}Filters" data-toggle="collapse" aria-expanded="true" class="product-filter-link">
        {{$attribute->title}}
    </a>
    <ul id="{{$attribute->id}}Filters" class="product-filter-content collapse in">
        <li>
            {!! BsForm::checkboxes2($attribute->title.'[]', null, $attribute->attributeValues->pluck('title', 'title'), Request::input($attribute),
            false,
            ['onChange' => 'this.form.submit()']
            ) !!}
        </li>
    </ul>
</section>
@endforeach