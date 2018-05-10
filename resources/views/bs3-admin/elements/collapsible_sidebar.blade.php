@push('includes')
<nav id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
    <h3>Menu</h3>
    </div>

    @component('elements.sidemenu')
        @endcomponent
</nav>
@endpush
@push('style')
<style>

    .wrapper {
        display: flex;
        align-items: stretch;
    }

    #sidebar {
        min-width: 250px;
        max-width: 250px;
        min-height: 100vh;
    }

    /**
    //To completely hide the sidebar, uncomment the line below
    #sidebar.active {
      margin-left: -250px;
    }
     */

    #sidebar {
        /* don't forget to add all the previously mentioned styles here too */
        background: white;
        border-right: 1px solid #ececec;
        transition: all 0.3s;
    }

    #sidebar .sidebar-header {
        padding: 20px;
    }

    #sidebar ul.components {
        padding: 20px 0;
    }

    #sidebar ul p {
        padding: 10px;
    }

    #sidebar ul li a {
        padding: 10px;
        font-size: 1.1em;
        display: block;
    }
    #sidebar ul li a:hover {
    }

    #sidebar ul li.active > a, a[aria-expanded="true"] {
    }

    /* Shrinking the sidebar from 250px to 80px and center aligining its content*/
    #sidebar.active {
        min-width: 80px;
        max-width: 80px;
        text-align: center;
    }

    /* Toggling the sidebar header content, hide the big heading [h3] and showing the small heading [strong] and vice versa*/
    #sidebar .sidebar-header strong {
        display: none;
    }
    #sidebar.active .sidebar-header h3 {
        display: none;
    }
    #sidebar.active .sidebar-header strong {
        display: block;
    }

    #sidebar ul li a {
        text-align: left;
    }

    #sidebar.active ul li a {
        padding: 20px 10px;
        text-align: center;
        font-size: 0.85em;
    }

    #sidebar.active ul li a i {
        margin-right:  0;
        display: block;
        font-size: 1.8em;
        margin-bottom: 5px;
    }

    /* Same dropdown links padding*/
    #sidebar.active ul ul a {
        padding: 10px !important;
    }

    /* Changing the arrow position to bottom center position,
       translateX(50%) works with right: 50%
       to accurately  center the arrow */
    #sidebar.active a[aria-expanded="false"]::before, #sidebar.active a[aria-expanded="true"]::before {
        top: auto;
        bottom: 5px;
        right: 50%;
        transform: translateX(50%);
    }

    a[data-toggle="collapse"] {
        position: relative;
    }

    a[aria-expanded="false"]::before, a[aria-expanded="true"]::before {
        content: "\f0d7";
        display: block;
        position: absolute;
        right: 20px;
        font:normal normal normal 14px/1 FontAwesome;
        font-size: 1em;
    }

    a[aria-expanded="true"]::before {
        content: "\f0d8";
    }
</style>
@endpush