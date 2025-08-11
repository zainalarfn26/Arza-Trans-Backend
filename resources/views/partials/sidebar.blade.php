@php
$menus = [
    [
        'name' => 'Dashboard',
        'url' => route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard'),
        'route' => auth()->user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard',
        'icon' => 'dashboard',
        'roles' => ['admin', 'user'],
    ],
    [
        'name' => 'Tipe Mobil',
        'url' => route('admin.carstype.index'),
        'route' => 'admin.carstype.index',
        'icon' => 'directions_car',
        'roles' => ['admin'],
    ],
    [
        'name' => 'Mobil',
        'url' => route('admin.cars.index'),
        'route' => 'admin.cars.index',
        'icon' => 'directions_car',
        'roles' => ['admin'],
    ],
    [
        'name' => 'List Mobil',
        'url' => route('user.cars.index'),
        'route' => 'user.cars.index',
        'icon' => 'directions_car',
        'roles' => ['user'],
    ],
    [
        'name' => 'Booking',
        'url' => route('user.bookings.index'),
        'route' => 'user.bookings.index',
        'icon' => 'directions_car',
        'roles' => ['user'],
    ],
    [
        'group' => 'Account Pages',
        'roles' => ['admin', 'user']
    ],
    [
        'name' => 'Logout',
        'url' => route('logout'),
        'icon' => 'logout',
        'roles' => ['admin', 'user'],
        'is_logout' => true,
    ],
];
@endphp

<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" id="iconSidenav"></i>
    <a class="navbar-brand m-0" href="#">
      <img src="{{ asset('assets/img/logo-ct-dark.png') }}" width="23" height="23" class="navbar-brand-img h-100" alt="main_logo">
      <span class="ms-1 font-weight-bold">ARZA_Trans</span>
    </a>
</div>
  <hr class="horizontal dark mt-0">
  <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
    <ul class="navbar-nav">
      @foreach ($menus as $menu)
        {{-- Group --}}
        @if (isset($menu['group']) && in_array(auth()->user()->role, $menu['roles']))
          <li class="nav-item mt-3">
            <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">
              {{ $menu['group'] }}
            </h6>
          </li>

        {{-- Menu --}}
        @elseif (in_array(auth()->user()->role, $menu['roles']))
          @php $isActive = isset($menu['route']) && request()->routeIs($menu['route']); @endphp
          <li class="nav-item">
            @if (!empty($menu['is_logout']))
              <form id="logout-form" action="{{ $menu['url'] }}" method="POST" class="d-none">
                @csrf
              </form>
              <a href="#" class="nav-link text-dark" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="material-symbols-rounded opacity-6">{{ $menu['icon'] }}</i>
                <span class="nav-link-text ms-1">{{ $menu['name'] }}</span>
              </a>
            @else
              <a class="nav-link {{ $isActive ? 'active bg-gradient-dark text-white' : 'text-dark' }}" href="{{ $menu['url'] }}">
                <i class="material-symbols-rounded opacity-6">{{ $menu['icon'] }}</i>
                <span class="nav-link-text ms-1">{{ $menu['name'] }}</span>
              </a>
            @endif
          </li>
        @endif
      @endforeach
    </ul>
  </div>
</aside>
