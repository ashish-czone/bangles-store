<nav class="navbar navbar-default navbar-fixed-top">
    <div class="container">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="{{route('home')}}">E-STORE</a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="main_navigation collapse navbar-collapse" id="navbar-collapse-1">
            @component('catalog::blocks.categories_menu_hover')
            @endcomponent
            <ul class="nav navbar-nav navbar-right">
                @guest
                <li><a href="{{route('customer.register')}}">Register</a></li>
                <li><a href="{{route('customer.login')}}">Login</a></li>
                @else
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Welcome {{Auth::user()->name}}<span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{route('customer.edit')}}">My Account</a></li>
                        <li><a href="{{route('watches.index')}}">My Wishlist</a></li>
                        <li><a href="{{route('orders.index')}}">My Orders</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="{{route('customer.logout')}}">Logout</a></li>
                    </ul>
                </li>
                @endguest
                <li>

                    @component('cart::blocks.cart')
                        @endcomponent
                       
                </li>

            </ul>
            <form id="search-form" action="{{route('product.search')}}" class="navbar-form navbar-right">
                <div class="form-group search-control">
                    <input type="text" name="term" class="form-control" placeholder="Search">
                    <div class="search-control-search-icon" onclick="getElementById('search-form').submit();"><i class="fa fa-search"></i></div>
                </div>
            </form>
        </div><!-- /.navbar-collapse -->
    </div><!-- /.container-fluid -->
</nav>