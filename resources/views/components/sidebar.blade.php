<div class="main-sidebar sidebar-style-2">
	<aside id="sidebar-wrapper">
		<div class="sidebar-brand">
			<a href="index.html"> <img alt="image" src="/assets/images/logo/logobp.png" style="width: 60px; height: 60px" class="header-logo" />
				{{-- <span class="logo-name">{{ Auth::user()->nama }}</span> --}}
			</a>
		</div>
		<ul class="sidebar-menu">
			<li class="menu-header">main</li>

			@auth('admin')
				<li class="dropdown{{ request()->routeIs('dashboard.admin') ? ' active' : '' }}">
					<a href="{{ route('dashboard.admin') }}" class="nav-link"><i
							data-feather="monitor"></i><span>Dashboard</span></a>
				</li>
			@elseauth('guru')
			<li class="dropdown{{ request()->routeIs('dashboard.guru') ? ' active' : '' }}">
				<a href="{{ route('dashboard.guru') }}" class="nav-link"><i
						data-feather="monitor"></i><span>Dashboard</span></a>
			</li>
			@elseauth('siswa')
			<li class="dropdown{{ request()->routeIs('dashboard.siswa') ? ' active' : '' }}">
				<a href="{{ route('dashboard.siswa') }}" class="nav-link"><i
						data-feather="monitor"></i><span>Dashboard</span></a>
			</li>
			@endauth

			@if (Auth::guard('siswa')->check())
				<x-spesifik_menu.siswa></x-spesifik_menu.siswa>
			@elseif(Auth::guard('guru')->check())
				<li class="menu-header">Manajemen</li>
				<x-spesifik_menu.guru></x-spesifik_menu.guru>
			@else
				<li class="menu-header">Manajemen</li>
				<x-spesifik_menu.admin></x-spesifik_menu.admin>
			@endif

			

			{{-- <li class="dropdown">
            <form action="{{ route('logout') }}" method="POST">
			@csrf
			<a href="{{ route('logout') }}" class="nav-link"><i data-feather="log-out"></i><span>Logout</span></a>
			</form>
			</li> --}}
			<li class="menu-header">Action</li>

			<li class="dropdown">
				<a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                             document.getElementById('logout-form').submit();">
					<i data-feather="log-out"></i>
					<span>Logout</span>
				</a>

				<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
					@csrf
				</form>
			</li>

		</ul>
	</aside>
</div>