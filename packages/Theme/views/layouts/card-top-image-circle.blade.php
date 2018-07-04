<div class="card-top-image-circle">
    <img class="img-circle" src="{{$item->image}}"/>
    <h3>{{$item->heading}}</h3>
    <h6>{{$item->sub_heading}}</h6>
    <p>{{$item->description}}</p>
    <p>{{$item->link}}</p>
</div>
@singlePush('style', 'card-top-image-circle')
<style>
    .card-top-image-circle{

    }
</style>
@endSinglePush