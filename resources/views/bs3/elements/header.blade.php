@section('header')
    <header id="top" class="clearfix">
    <!--top-->
    <div class="container">
        <div class="top row">
            <div class="col-sm-6 phone-shopping">
                <span><a href="mailto:info@tajmahalbangle.com">SEND MAIL</a></span>
            </div>
            <div class="col-sm-18">
                <ul class="text-right" style="display: flex">
                    <li class="customer-links hidden-xs" style="flex: 1">
                        <ul id="accounts" class="list-inline">
                            @auth('customers')
                                <li class="my-account">
                                    <a href="{{route('customers.edit')}}">My Account</a>
                                </li>
                                <li class="my-account">
                                    <a href="{{route('customers.logout')}}">Logout</a>
                                </li>
                            @endauth
                            @guest('customers')
                                <li class="login">
							<span id="loginButton" class="dropdown-toggle" data-toggle="dropdown">
								<a href="{{route('customers.login')}}">Login</a>
								<i id="login-link-id" class="sub-dropdown1"></i>
								<i class="sub-dropdown"></i>
							</span>
                                <!-- Customer Account Login -->
                                <div id="loginBox" class="dropdown-menu text-left">
                                        {!! BsForm::open(['route' => 'customers.login', 'id' => "customer_login_form", 'onsubmit' => "return loginSubmitHandler()"]) !!}
                                        <div id="bodyBox">
                                            <ul class="control-container customer-accounts list-unstyled">
                                                <li id="errors-pane" class="clearfix text-danger">

                                                </li>
                                                <li class="clearfix">
                                                    <label for="customer_email_box" class="control-label">Email Address <span class="req">*</span></label>
                                                    <input type="email" value="" name="login" id="customer_email_box" class="form-control">
                                                </li>
                                                <li class="clearfix">
                                                    <label for="customer_password_box" class="control-label">Password <span class="req">*</span></label>
                                                    <input type="password" value="" name="password" id="customer_password_box" class="form-control password">
                                                </li>
                                                <li class="clearfix">
                                                    <button class="action btn btn-1" type="submit">Login <i class="fa fa-spinner fa-spin" style="font-size:18px; display:none;"></i></button>
                                                </li>
                                                <li class="clearfix">
                                                    <a class="action btn btn-1" href="{{route('customers.forgotPasswordForm')}}">Forgot Password</a>
                                                </li>
                                            </ul>
                                        </div>
                                    {!! BsForm::close() !!}
                                </div>
                            </li>

                                <li>/</li>
                                <li class="register">
                                    <a href="{{route('customers.register')}}" id="customer_register_link">Create an account</a>
                                </li>
                            @endguest
                        </ul>
                    </li>
                    <li id="widget-social">
                        <ul class="list-inline">
                            <li><a target="_blank" href="{{config('facebook')}}" class="btooltip swing" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="Facebook"><i class="fa fa-facebook"></i></a></li>
                            <li><a target="_blank" href="{{config('instagram')}}" class="btooltip swing" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="Instagram"><i class="fa fa-instagram"></i></a></li>
                            <li><a target="_blank" href="{{config('pinterest')}}" class="btooltip swing" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="Pinterest"><i class="fa fa-pinterest"></i></a></li>
                            <li><a target="_blank" href="{{config('linkedin')}}" class="btooltip swing" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="LinkedIn"><i class="fa fa-linkedin"></i></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!--End top-->
    <div class="line"></div>
    <!-- Navigation -->
    <div class="container">
        <div class="top-navigation">
            <ul id="cart-overlay" class="list-inline">
                <li class="top-logo">
                    <a id="site-title" href="{{route('home')}}" title="{{config('app.name')}}">
                        <img class="img-responsive site-logo"
                             @if(isset($logo) && !$logo->isEmpty())
                             src="{{$logo->first()->file}}"
                             @endif
                             alt="{{config('app.name')}}">
                    </a>
                </li>
                <li class="navigation">
                    <nav class="navbar">
                        <div class="clearfix" style="display: flex; justify-content: flex-end;">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                    <span class="sr-only">Toggle main navigation</span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                            </div>
                            <div class="is-mobile visible-xs">
                                <ul class="list-inline">
                                    <li class="is-mobile-menu">
                                        <div class="btn-navbar" data-toggle="collapse" data-target=".navbar-collapse">
											<span class="icon-bar-group">
											<span class="icon-bar"></span>
											<span class="icon-bar"></span>
											<span class="icon-bar"></span>
											</span>
                                        </div>
                                    </li>
                                    @auth('customers')
                                    <li class="is-mobile-login">
                                        <div class="btn-group">
                                            <div class="dropdown-toggle" data-toggle="dropdown">
                                                <i class="fa fa-user"></i>
                                            </div>
                                            <ul class="customer dropdown-menu">
                                                <li class="my-account">
                                                    <a href="{{route('customers.edit')}}">My Account</a>
                                                </li>
                                                <li class="my-account">
                                                    <a href="{{route('customers.logout')}}">Logout</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    @endauth
                                    @guest('customers')
                                    <li class="is-mobile-login">
                                        <div class="btn-group">
                                            <div class="dropdown-toggle" data-toggle="dropdown">
                                                <i class="fa fa-user"></i>
                                            </div>
                                            <ul class="customer dropdown-menu">
                                                <li class="logout">
                                                    <a href="{{route('customers.login')}}">Login</a>
                                                </li>
                                                <li class="account last">
                                                    <a href="{{route('customers.register')}}">Register</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    @endguest
                                    <li class="is-mobile-wl">
                                        <a href="{{route('watches.index')}}"><i class="fa fa-heart"></i></a>
                                    </li>
                                    <li class="is-mobile-cart">
                                        <a href="{{route('cart.checkout')}}"><i class="fa fa-shopping-cart"></i><span class="badge badge-light" style="position: absolute;top: 8px;margin-left: -20px;">@{{ cart.cartItems?getTotalQuantity():0 }}</span></a>
                                    </li>
                                </ul>
                            </div>
                            <div id="menu-items" class="collapse navbar-collapse">
                                <div class="menu-wrapper">
                                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                        Close x
                                    </button>
                                    {!! \Czone\Theme\Themes\ThemeHelper::themePosition('top_menu') !!}
                                </div>

                            </div>
                        </div>
                    </nav>
                </li>
                <li class="top-search hidden-xs">
                    <div class="header-search">
                        <a href="#">
							<span data-toggle="dropdown">
							<i class="fa fa-search"></i>
							<i class="sub-dropdown1"></i>
							<i class="sub-dropdown"></i>
							</span>
                        </a>
                        <form id="header-search" class="search-form dropdown-menu" action="{{route('product.search')}}" method="get">
                            <input type="text" name="term"  autocomplete="off" value="" placeholder="Search something...">
                            <button type="submit" class="btn">Search</button>
                        </form>
                    </div>
                </li>
                <!-------CART--------->
                <li class="umbrella hidden-xs">
                    <div id="umbrella" class="list-inline unmargin">
                        <div class="cart-link">
                            <a href="{{route('cart.checkout')}}" class="dropdown-toggle dropdown-link" data-toggle="dropdown">
                                <i class="sub-dropdown1"></i>
                                <i class="sub-dropdown"></i>
                                <div class="num-items-in-cart">
										<span class="icon">
										  Cart
										  <span class="number">@{{ cart.cartItems?getTotalQuantity():0 }}</span>
										</span>
                                </div>
                            </a>
                            <div id="cart-info" class="dropdown-menu" style="display: none;">
                                <template v-if="cart.cartItems && cart.cartItems.length > 0">
                                    <div id="cart-content">
                                        <div class="items control-container">

                                            <div v-for="(item, index) in cart.cartItems" class="row items-wrapper">
                                                <a class="cart-close" :href="deleteUrl+'/'+item.id" title="Remove This Item" onclick="return confirm('Are you sure you would like to remove this item from the shopping Bag?');"><i class="fa fa-times"></i></a>
                                                <div class="col-md-8 cart-left">
                                                    <a class="cart-image" :href="item.cartable.product_url" :title="item.cartable.title" >

                                                        <img :src="item.cartable.image?item.cartable.image.file_thumbnails['SMALL']:defaultImage" :alt="item.cartable.image && item.cartable.image.alt ? item.cartable.image.alt : item.cartable.title" />
                                                    </a>
                                                </div>
                                                <div class="col-md-16 cart-right">
                                                    <div class="cart-title">
                                                        <a :href="item.cartable.product_url">@{{ item.cartable.product?item.cartable.product.title:item.cartable.title }}</a>
                                                        <span v-if="item.cartable.attributeValues" v-for="(attribute,index) in item.cartable.attributeValues">
                                                            @{{attribute.attribute.title}}: @{{(item.cartable.attributeValues.length-1>index)?attribute.title+',':attribute.title}}

                                                        </span>
                                                    </div>
                                                    <div class="cart-price">
                                                        @{{ getFormattedPrice(item.cartable.price) }}<span class="x"> x </span>@{{ item.quantity }}
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="subtotal">
                                            <span>Total: </span><span class="cart-total-right">@{{ getFormattedPrice(cart.amount) }}</span>
                                        </div>
                                        <div class="subtotal">
                                             <p class="text-info" style="font-size: 9px">Tax will be shown, after shipping info is submitted(for INDIA only).</p>
                                        </div>
                                        <div class="action">
                                            <button class="btn" onclick="window.location='{{route('checkout.init')}}'">CHECKOUT</button>
                                            <a class="btn btn-1" href="{{route('cart.checkout')}}">View Cart</a>
                                        </div>
                                    </div>
                                </template>
                                <template v-if="!cart.cartItems || cart.cartItems.length === 0">
                                    <div>There are no items in your cart!</div>
                                </template>
                            </div>
                        </div>
                    </div>
                </li>
                <!-------CART--------->
                {{--<li class="mobile-search visible-xs">--}}
                    {{--<form id="mobile-search" class="search-form" action="{{route('product.search')}}" method="get">--}}
                        {{--<input type="hidden" name="type" value="product">--}}
                        {{--<input type="text" class="" name="term" value="" autocomplete="off" placeholder="Search something...">--}}
                        {{--<button type="submit" class="search-submit" title="search"><i class="fa fa-search"></i></button>--}}
                    {{--</form>--}}
                {{--</li>--}}
            </ul>
        </div>
        <!--End Navigation-->

    </div>
</header>
    <div class="container" style="background-color: #f7f7f7">
    <div class="top-navigation">
        <div class="mobile-search visible-xs">
            <form id="mobile-search" class="search-form" action="{{route('product.search')}}" method="get">
                <input type="hidden" name="type" value="product">
                <input type="text" class="" name="term" value="" autocomplete="off" placeholder="Search something...">
                <button type="submit" class="search-submit" title="search"><i class="fa fa-search"></i></button>
            </form>
        </div>
    </div>
    </div>
@endsection
@push('script')
    <script>

       /* new Vue({
            el: '#menu-items',
            data: {
                list: []
            },
            methods:{

            }
        })*/

        new Vue({
            el:'#cart-overlay',
            data:{
                cart: {!! json_encode(app(\Czone\ECommerce\Cart\Controllers\CartController::class)->blockCart()) !!},
                deleteUrl: "{{url('/cart/remove/')}}",
                defaultImage: '{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}'

            },
            mounted: function () {
                Vue.EventBus.$on('cart_changed', this.update);
            },
            methods:{
                update: function (cart) {
                    this.cart = cart;
                },
                getTotalQuantity(){
                    return _.reduce(this.cart.cartItems, function (sum, item) {
                        return sum + item.quantity;
                    }, 0);
                }
            }
        })

        // below lines are by default theme provided
        function addaffix(scr){
            if($(window).innerWidth() >= 1024){
                if(scr > $('#top').innerHeight()){
                    if(!$('#top').hasClass('affix')){
                        $('#top').addClass('affix').addClass('animated');

                    }
                }
                else{
                    if($('#top').hasClass('affix')){
                        $('#top').prev().remove();
                        $('#top').removeClass('affix').removeClass('animated');

                    }
                }
            }
            else $('#top').removeClass('affix');
        }
        $(window).scroll(function() {
            var scrollTop = $(this).scrollTop();
            addaffix(scrollTop);
        });
        $( window ).resize(function() {
            var scrollTop = $(this).scrollTop();
            addaffix(scrollTop);
        });

        function loginSubmitHandler()
        {
            var form = $('#customer_login_form')

            var spinner = form.find(':submit > .fa-spinner');

            spinner.show()

            $.post(form[0].action, form.serialize())
                .done(function(data){
                    //console.log('success', data)
                    window.location='{{route('customers.edit')}}'
                    spinner.hide()
                })
                .fail(function(error){
                    var str = ''
                    if(error.status==422 || error.status==423)
                    {
                        var err = JSON.parse(error.responseText)
                        err = err.errors
                        for (var key in err) {
                            if (err.hasOwnProperty(key)) {
                                str+='<span>'+err[key]+'</sapn>';
                            }
                        }
                    }
                    $('#errors-pane').html(str)
                    spinner.hide()
                    //console.log('fail', error)
                })

            return false;
        }

        //# sourceURL=popupCart.js
    </script>
@endpush