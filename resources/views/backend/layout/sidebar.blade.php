
<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Sidebar - Brand -->
<a class="sidebar-brand d-flex align-items-center justify-content-center" href="/admin/dashboard">
    <div class="sidebar-brand-icon">
        <i class="fas fa-user-circle"></i>
    </div>
    <div class="sidebar-brand-text mx-3">{{auth()->user()->name}}</div>
</a>

<!-- Divider -->
<hr class="sidebar-divider my-0">

<!-- Nav Item - Dashboard -->
<li class="nav-item active">
    <a class="nav-link" href="/admin/dashboard">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span></a>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Heading -->
<div class="sidebar-heading">
    Menu
</div>

<!-- Nav Item - Pages Collapse Menu -->
@php
    $menus = session('menus_data')['menus'];
    $pages = session('menus_data')['pages'];
@endphp

@foreach($menus as $menu)
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse{{ $menu->id }}" 
            aria-expanded="true" aria-controls="collapse{{ $menu->id }}">
            <i class="fas {{ $menu->menu_icon }}"></i>
            <span>{{ $menu->menu_name }}</span>
        </a>
        <div id="collapse{{ $menu->id }}" class="collapse" aria-labelledby="heading{{ $menu->id }}" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                @foreach($pages as $page)
                    @if($page->menu_id == $menu->menu_id)
                        <a class="collapse-item" href="/admin/{{ $page->page_url }}">{{ $page->page_name }}</a>
                    @endif
                @endforeach
            </div>
        </div>
    </li>
@endforeach


<!-- Divider -->
<hr class="sidebar-divider">

<!-- Nav Item - Tables -->
<li class="nav-item">
    <a class="nav-link" href="#">
        <i class="fas fa-fw fa-table"></i>
        <span>Tables</span></a>
</li>

</ul>
<!-- End of Sidebar -->