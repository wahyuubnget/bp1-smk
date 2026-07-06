<div class="main-sidebar">
<aside id="sidebar-wrapper">

<div class="sidebar-brand">
<a href="{{ route('dashboard.admin') }}">
<img alt="image"
src="/assets/images/logo/logobp.png"
style="width:60px;height:60px"
class="header-logo">
</a>
</div>

<ul class="sidebar-menu">

<li class="menu-header">Main</li>


{{-- DASHBOARD ADMIN --}}
@auth('admin')

<li class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
<a href="{{ route('dashboard.admin') }}" class="nav-link">
<i data-feather="monitor"></i>
<span>Dashboard</span>
</a>
</li>

@endauth


{{-- DASHBOARD GURU --}}
@auth('guru')

<li class="{{ request()->routeIs('dashboard.guru') ? 'active' : '' }}">
<a href="{{ route('dashboard.guru') }}" class="nav-link">
<i data-feather="monitor"></i>
<span>Dashboard</span>
</a>
</li>

@endauth


{{-- DASHBOARD SISWA --}}
@auth('siswa')

<li class="{{ request()->routeIs('dashboard.siswa') ? 'active' : '' }}">
<a href="{{ route('dashboard.siswa') }}" class="nav-link">
<i data-feather="monitor"></i>
<span>Dashboard</span>
</a>
</li>

@endauth



{{-- MENU MANAJEMEN --}}
<li class="menu-header">Manajemen</li>

@if (Auth::guard('siswa')->check())

<x-spesifik_menu.siswa></x-spesifik_menu.siswa>

@elseif(Auth::guard('guru')->check())

<x-spesifik_menu.guru></x-spesifik_menu.guru>

@else

<x-spesifik_menu.admin></x-spesifik_menu.admin>

@endif



<li class="menu-header">Action</li>

<li>

<a href="{{ route('logout') }}"
class="nav-link"
onclick="event.preventDefault();
document.getElementById('logout-form').submit();">

<i data-feather="log-out"></i>
<span>Logout</span>

</a>

<form id="logout-form"
action="{{ route('logout') }}"
method="POST"
class="d-none">

@csrf

</form>

</li>


</ul>

</aside>
</div>