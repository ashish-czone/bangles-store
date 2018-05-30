<header id="top" class="clearfix"><!--top-->
<div class="container">
<div class="top row">
<div class="col-md-6 phone-shopping">PHONE SHOPING (01) 123 457 UJ</div>
<div class="col-md-18">
<ul class="text-right">
<li class="customer-links hidden-xs">
<ul id="accounts" class="list-inline">@auth('customer')
<li class="my-account"><a href="{{route('customer.edit')}}">My Account</a></li>
<li class="my-account"><a href="{{route('customer.logout')}}">Logout</a></li>
@endauth @guest('customer')
<li class="login"><span id="loginButton" class="dropdown-toggle" data-toggle="dropdown"> <a href="{{route('customer.login')}}">Login</a> </span> <!-- Customer Account Login -->
<div id="loginBox" class="dropdown-menu text-left">{!! BsForm::open(['route' =&gt; 'customer.login', 'id' =&gt; "customer_login_form"]) !!}
<div id="bodyBox">
<ul class="control-container customer-accounts list-unstyled">
<li id="errors-pane" class="clearfix text-danger">&nbsp;</li>
<li class="clearfix"><label class="control-label" for="customer_email_box">Email Address <span class="req">*</span></label> <input id="customer_email_box" class="form-control" name="email" type="email" value="" /></li>
<li class="clearfix"><label class="control-label" for="customer_password_box">Password <span class="req">*</span></label> <input id="customer_password_box" class="form-control password" name="password" type="password" value="" /></li>
<li class="clearfix"><a class="action btn btn-1" href="{{route('customer.login')}}">Login</a></li>
<li class="clearfix"><a class="action btn btn-1" href="{{route('customer.register')}}">Create an account</a></li>
</ul>
</div>
{!! BsForm::close() !!}</div>
</li>
<li>/</li>
<li class="register"><a id="customer_register_link" href="{{route('customer.register')}}">Create an account</a></li>
@endguest</ul>
</li>
<li id="widget-social">
<ul class="list-inline">
<li>&nbsp;</li>
<li>&nbsp;</li>
<li>&nbsp;</li>
</ul>
</li>
</ul>
</div>
</div>
</div>
<!--End top-->
<div class="line">&nbsp;</div>
<!-- Navigation -->
<div class="container">
<div class="top-navigation">
<ul class="list-inline">
<li class="top-logo"><a id="site-title" title="Jewelry - HTML Template theme" href="{{route('home')}}"> <img class="img-responsive" src="{{asset(theme_url('images/logo.png'))}}" alt="Jewelry - HTML Template theme" /> </a></li>
<li class="navigation"><nav class="navbar">
<div class="clearfix">
<div class="navbar-header"><button class="navbar-toggle" type="button" data-toggle="collapse" data-target=".navbar-collapse"> <span class="sr-only">Toggle main navigation</span> </button></div>
<div class="is-mobile visible-xs">
<ul class="list-inline">
<li class="is-mobile-menu">
<div class="btn-navbar" data-toggle="collapse" data-target=".navbar-collapse">&nbsp;</div>
</li>
@auth('customer')
<li class="is-mobile-login">
<div class="btn-group">
<div class="dropdown-toggle" data-toggle="dropdown">&nbsp;</div>
<ul class="customer dropdown-menu">
<li class="my-account"><a href="{{route('customer.edit')}}">My Account</a></li>
<li class="my-account"><a href="{{route('customer.logout')}}">Logout</a></li>
</ul>
</div>
</li>
@endauth @guest('customer')
<li class="is-mobile-login">
<div class="btn-group">
<div class="dropdown-toggle" data-toggle="dropdown">&nbsp;</div>
<ul class="customer dropdown-menu">
<li class="logout"><a href="{{route('customer.login')}}">Login</a></li>
<li class="account last"><a href="{{route('customer.register')}}">Register</a></li>
</ul>
</div>
</li>
@endguest
<li class="is-mobile-wl">&nbsp;</li>
<li class="is-mobile-cart">&nbsp;</li>
</ul>
</div>
<div id="menu-items" class="collapse navbar-collapse">@php $list = Czone\Theme\Menus\Models\MenuItem::where('menu_id', 1)-&gt;get(); @endphp
<ul class="nav navbar-nav hoverMenuWrapper">@foreach($list as $item)
<li class="nav-item active"><a href="{!! Route::has($item-&gt;route)?route($item-&gt;route, $item-&gt;params):$item-&gt;route !!}"> {{$item-&gt;alt_label?$item-&gt;alt_label:$item-&gt;title}} </a></li>
@endforeach</ul>
</div>
</div>
</nav></li>
<li class="top-search hidden-xs">
<div class="header-search"><form id="header-search" class="search-form dropdown-menu" action="{{route('product.search')}}" method="get"><input autocomplete="off" name="term" type="text" value="" placeholder="Search something..." /> <button class="btn" type="submit">Search</button></form></div>
</li>
<!-------CART--------->
<li id="cart-overlay" class="umbrella hidden-xs">
<div id="umbrella" class="list-inline unmargin">
<div class="cart-link">
<div class="num-items-in-cart"><span class="icon"> Cart <span class="number">@{{ cart.cartItems?getTotalQuantity():0 }}</span> </span></div>
<div id="cart-info" class="dropdown-menu" style="display: none;">
<div id="cart-content">
<div class="items control-container">
<div class="row items-wrapper">
<div class="col-md-8 cart-left"><a class="cart-image"> <img /> </a></div>
<div class="col-md-16 cart-right">
<div class="cart-title"><a>@{{ item.cartable.title }}</a></div>
<div class="cart-price">{{config('catalog.currency_symbol')}} @{{ item.cartable.price }}<span class="x"> x </span>@{{ item.quantity }}</div>
</div>
</div>
</div>
<div class="subtotal">Subtotal:<span class="cart-total-right">{{config('catalog.currency_symbol')}}@{{ cart.amount }}</span></div>
<div class="action"><button class="btn">CHECKOUT</button> <a class="btn btn-1" href="{{route('cart.checkout')}}">View Cart</a></div>
</div>
<div>There are no items in your cart!</div>
</div>
</div>
</div>
</li>
<!-------CART--------->
<li class="mobile-search visible-xs"><form id="mobile-search" class="search-form" action="{{route('product.search')}}" method="get"><input name="type" type="hidden" value="product" /> <input class="" autocomplete="off" name="term" type="text" value="" placeholder="Search something..." /> <button class="search-submit" title="search" type="submit"></button></form></li>
</ul>
</div>
<!--End Navigation--></div>
</header>