<div class="card-left-image-circle">
    <img class="img-circle" src="{{$item->image}}"/>
    <div>
        <h3>{{$item->heading}}</h3>
        <h6>{{$item->sub_heading}}</h6>
        <p>{{$item->description}}</p>
        <p>{{$item->link}}</p>
    </div>
</div>
@singlePush('style', 'card-left-image-circle')
<style>
    .card-top-image-circle{

    }
</style>
@endSinglePush