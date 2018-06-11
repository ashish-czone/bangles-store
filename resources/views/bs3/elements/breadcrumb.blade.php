<div id="breadcrumb" class="breadcrumb">
    <div itemprop="breadcrumb" class="container">
        <div class="row">
            <div class="col-md-24">
                @foreach($links as $index=>$link)
                    @if($index<count($links)-1)
                        <a href="{{$link['href']}}" class="homepage-link" title="{{$link['title']}}">{{$link['title']}}</a>
                        <span>/</span>
                    @else
                        @if(isset($link['link']) && $link['href'])
                            <a href="{{$link['href']}}" class="homepage-link" title="{{$link['title']}}">{{$link['title']}}</a>
                        @else
                            <span class="page-title">{{$link['title']}}</span>
                        @endif
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>