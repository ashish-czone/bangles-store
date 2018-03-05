<!-- Sidebar Links -->
<ul class="list-unstyled components">
    <li class="">
        <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false">
            <i class="glyphicon glyphicon-home"></i>
            Home
        </a>
    </li>
    <li class="{{Request::is('admin/catalog/products/index')?'active':''}}">
        <a class="{{Request::is('admin/catalog/products/index')?'':'collapsed'}}" href="#products-submenu" data-toggle="collapse" aria-expanded="false">
            <i class="glyphicon glyphicon-duplicate"></i>
            Products
        </a>
        <ul class="{{Request::is('admin/catalog/products/index')?'in':''}} collapse list-unstyled" id="products-submenu">
            <li><a href="{{url('/admin/catalog/products/index')}}">Products</a></li>
            {{--<li><a href="{{url('/admin/catalog/product_variants/index')}}">Variants</a></li>--}}
            <li><a href="{{url('/admin/catalog/product_categories/index')}}">Categories</a></li>
            <li><a href="{{url('/admin/attributes/attributes/index')}}">Attributes</a></li>
            <li><a href="{{url('/admin/tags/tags/index')}}">Tags</a></li>
        </ul>
    </li>
    <li>
        <a href="{{url('/admin/sales/orders/index')}}">
            <i class="glyphicon glyphicon-link"></i>
            Orders
        </a>
    </li>
    <li>
        <a href="{{url('/admin/users/customers/index')}}">
            <i class="glyphicon glyphicon-link"></i>
            Customers
        </a>
    </li>
    <li>
        <a href="#newsletters-submenu" data-toggle="collapse" aria-expanded="false">
            <i class="glyphicon glyphicon-duplicate"></i>
            Marketing
        </a>
        <ul class="collapse list-unstyled" id="newsletters-submenu">
            <li><a href="{{url('/admin/newsletters/newsletter_templates/index')}}">Newsletter Templates</a></li>
            <li><a href="{{url('/admin/newsletters/newsletter_subscribers/index')}}">Newsletter Subscribers</a></li>
            <li><a href="{{url('/admin/newsletters/newsletter_queues/index')}}">Newsletter Queues</a></li>
        </ul>
    </li>
    <li>
        <a href="#cms-submenu" data-toggle="collapse" aria-expanded="false">
            <i class="glyphicon glyphicon-duplicate"></i>
            CMS
        </a>
        <ul class="collapse list-unstyled" id="cms-submenu">
            <li><a href="{{url('/admin/cms/pages/index')}}">Pages</a></li>
        </ul>
    </li>
    <li>
        <a href="#themes-submenu" data-toggle="collapse" aria-expanded="false">
            <i class="glyphicon glyphicon-duplicate"></i>
            Themes
        </a>
        <ul class="collapse list-unstyled" id="themes-submenu">
            <li><a href="{{url('/admin/widgets/widgets/index')}}">Widgets</a></li>
            <li><a href="{{url('/admin/menus/menus/index')}}">Menus</a></li>
            <li><a href="{{url('/admin/banners/theme_banners/index')}}">Banners</a></li>
        </ul>
    </li>
    <li>
        <a href="{{url('/admin/users/users/index')}}">
            <i class="glyphicon glyphicon-link"></i>
            Users
        </a>
    </li>
    <li>
        <a href="{{url('/admin/users/users/userprofile')}}">
            <i class="glyphicon glyphicon-link"></i>
            My Profile
        </a>
    </li>
    <li>
        <a href="{{url('/admin/tasks/tasks/index')}}">
            <i class="glyphicon glyphicon-link"></i>
            Tasks
        </a>
    </li>
    <li>
        <a href="#settings" data-toggle="collapse" aria-expanded="false">
            <i class="glyphicon glyphicon-send"></i>
            Settings
        </a>
        <ul class="collapse list-unstyled" id="settings">
            <li><a href="{{url('/admin/settings/settings/edit')}}">Config</a></li>
            <li><a href="{{url('/admin/tax/tax_classes/index')}}">Tax Classes</a></li>
            <li><a href="{{url('/admin/tax/tax_rules/index')}}">Tax Rules</a></li>
            <li><a href="{{url('/admin/sales/payment_methods/index')}}">Payment Providers</a></li>
            <li><a href="{{url('/admin/notifications/notification_templates/index')}}">Notification Templates</a></li>
        </ul>
    </li>
    <li>
        <a href="{{route('admin.getLogout')}}">
            <i class="glyphicon glyphicon-send"></i>
            Logout
        </a>
    </li>
</ul>