@section('fixed_topbar')
<div class="fixed-topbar">
    <a href="#" id="sidebarCollapse" class="mobile-menu-icon"><i class="fa fa-bars"></i></a>
    <ul class="topbar-right">
        <li>
            <div class="top-right-menu">
                <div class="notifications dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-bell"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        {!! block(\Czone\Core\Notifications\Controllers\Admin\NotificationsAdminController::class, 'unread') !!}
                    </div>
                </div>
                <div class="dropdown">
                    <button class="username-btn btn dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        {{Auth::user()->name}}
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="{{route('admin.edit')}}">My Profile</a>
                        <a class="dropdown-item" href="{{route('admin.logout')}}">Logout</a>
                    </div>
                </div>
            </div>

        </li>
    </ul>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function () {

        $('#sidebarCollapse').on('click', function () {
            $('#sidebar').toggleClass('active');
        });

    });
</script>
@endpush

@push('style')
<style>
    .fixed-topbar{
        background-color: #17a2b8;
        border-bottom: 1px solid #17a2b8;
        height: 70px;
        top:0;
        width: 100%;
        z-index: 999;
        color: #fff;
        display: flex;
        align-items: center;
        font-size: 1.2rem;
        padding: 20px;
    }

    
    .mobile-menu-icon{
        flex: 1;
        color: #fff;
    }

    .topbar-right{
        margin: 0;
    }

    .top-right-menu{
        display: flex;
    }

    .top-right-menu .notifications .dropdown-menu{
        padding: 0;
    }

    .top-right-menu .btn, .top-right-menu .btn:hover{
        background: transparent;
        color: #fff;
    }

    .top-right-menu .show .dropdown-menu{
        transform: scale(1)!important;
    }

    .top-right-menu .dropdown-menu{
        transform: scale(0)!important;
        top:100%!important;
        left: auto!important;
        right: 0;
        transition: transform 0.15s ease-out;
    }



</style>
@endpush