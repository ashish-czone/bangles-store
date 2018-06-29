@extends('layouts.app', ['bodyClasses' => 'notouch'])
@section('title')
    {{'Contact Us'}}
@endsection
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">
                {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                       [
                           'title' =>  'Home',
                           'href'  =>  route('home')
                       ],
                       [
                           'title' => 'Contact',
                           'href'  =>  '#'
                       ]
               ]) !!}

                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header">
                                <h1 id="page-title">Contact Us</h1>
                            </div>
                        </div>
                    </div>
                    <div id="col-main" class="contact-page clearfix">
                        <div class="group-contact clearfix">
                            <div class="container">
                                <div class="row">
                                    <div class="left-block col-md-12">

                                            {!! BsForm::open(['route' => 'contactUsForm.post', 'method'=> 'POST', 'class'  =>  'contact-form'
                        ]) !!}
                                            <ul id="contact-form" class="row list-unstyled">
                                                <li class="">
                                                    <h3>DROP US A LINE</h3>
                                                </li>
                                                <li class="">
                                                    <label class="control-label" for="name">Your Name<span class="req">*</span></label>
                                                    <input type="text" id="name" value="{{old('name')}}" class="form-control" name="name">
                                                    @include('elements.form_element_error', ['attribute' => 'name'])
                                                </li>
                                                <li class="clearfix"></li>
                                                <li class="">
                                                    <label class="control-label" for="email">Your Email<span class="req">*</span></label>
                                                    <input type="email" id="email" value="{{old('email')}}" class="form-control email" name="email">
                                                    @include('elements.form_element_error', ['attribute' => 'email'])
                                                </li>
                                                <li class="clearfix"></li>
                                                <li class="">
                                                    <label class="control-label" for="contact">Your Contact Number<span class="req">*</span></label>
                                                    <input type="text" id="contact" value="{{old('contact')}}" class="form-control contact" name="contact">
                                                    @include('elements.form_element_error', ['attribute' => 'contact'])
                                                </li>

                                                <li class="clearfix"></li>

                                                <li class="">
                                                    <label class="control-label" for="purpose">Purpose<span class="req">*</span></label>
                                                    <select class="form-control" id="purpose" name="purpose">
                                                        @foreach($purposes as $key=>$value)
                                                            <option @if(old('purpose')==$key) selected @endif value="{{$key}}">{{$value}}</option>
                                                        @endforeach

                                                    </select>
                                                    @include('elements.form_element_error', ['attribute' => 'purpose'])
                                                </li>
                                                <li class="clearfix"></li>
                                                <li class="">
                                                    <label class="control-label" for="message">Your Message<span class="req">*</span></label>
                                                    <textarea id="message" rows="5" class="form-control" name="body">{{old('body')}}</textarea>
                                                    @include('elements.form_element_error', ['attribute' => 'body'])
                                                </li>
                                                <li class="clearfix"></li>
                                                <li class="unpadding-top">
                                                    <button type="submit" class="btn">Submit Contact</button>
                                                </li>
                                            </ul>
                                        {!! BsForm::close() !!}
                                    </div>

                                    <div class="right-block contact-content col-md-12">
                                        <h6 class="sb-title"><i class="fa fa-home"></i> Contact Information</h6>
                                        <div class="row">
                                            <ul class="right-content col-md-12">
                                                <li class="title">
                                                    <h6>Office Address</h6>
                                                </li>
                                                <li class="address">
                                                    <p>
                                                        249 Ung Van Khiem Street, Binh Thanh Dist, HCM city
                                                    </p>
                                                </li>
                                                <li class="phone">+84 0123456xxx</li>
                                                <li class="email"><i class="fa fa-envelope"></i><a href="#">support@designshopify.com</a></li>
                                            </ul>
                                            <ul class="right-content col-md-12">
                                                <li class="title">
                                                    <h6>Office Address</h6>
                                                </li>
                                                <li class="address">
                                                    <p>
                                                        249 Ung Van Khiem Street, Binh Thanh Dist, HCM city
                                                    </p>
                                                </li>
                                                <li class="phone">+84 0123456xxx</li>
                                                <li class="email"><i class="fa fa-envelope"></i><a href="#">support@designshopify.com</a></li>
                                            </ul>
                                        </div>
                                        <div class="row">
                                            <ul class="right-content col-md-12">
                                                <li class="title">
                                                    <h6>Office Address</h6>
                                                </li>
                                                <li class="address">
                                                    <p>
                                                        249 Ung Van Khiem Street, Binh Thanh Dist, HCM city
                                                    </p>
                                                </li>
                                                <li class="phone">+84 0123456xxx</li>
                                                <li class="email"><i class="fa fa-envelope"></i><a href="#">support@designshopify.com</a></li>
                                            </ul>
                                        </div>

                                        <ul class="right-content">
                                            <li class="title">
                                                <h6>Follow Us on</h6>
                                            </li>
                                            <li class="facebook"><a href="{{config('facebook')}}"><span class="fa-stack fa-lg btooltip" title="" data-original-title="Facebook"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-facebook fa-inverse fa-stack-1x"></i></span></a></li>
                                            <li class="pinterest"><a href="{{config('pinterest')}}"><span class="fa-stack fa-lg btooltip" title="" data-original-title="Pinterest"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-pinterest fa-inverse fa-stack-1x"></i></span></a></li>
                                            <li class="instagram"><a href="{{config('instagram')}}"><span class="fa-stack fa-lg btooltip" title="" data-original-title="Instagram"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-instagram fa-inverse fa-stack-1x"></i></span></a></li>

                                            <li class="linkedin"><a href="{{config('linkedin')}}"><span class="fa-stack fa-lg btooltip" title="" data-original-title="LinkedIn"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-linkedin fa-inverse fa-stack-1x"></i></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div id="contact_map_wrapper">
                                <div id="contact_map" class="map"></div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
@push('script')
<script type="text/javascript" src="http://maps.google.com/maps/api/js?{{config('google.map_api_key')?'key='.config('google.map_api_key'):NULL}}&sensor=true"></script>
<script type="application/javascript" src="{{asset(theme_url('js/jquery.gmap.min.js'))}}"></script>
<script>
    if(jQuery().gMap){
        if($('#contact_map').length){
            $('#contact_map').gMap({
                zoom: 17,
                scrollwheel: false,
                maptype: 'ROADMAP',
                markers:[
                    {
                        address: '249 Ung Văn Khiêm, phường 25, Ho Chi Minh City, Vietnam',
                        html: '_address'
                    }
                ]
            });
        }
    }
</script>
@endpush