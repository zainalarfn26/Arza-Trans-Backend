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
        'group' => 'Admin Management',
        'roles' => ['admin']
    ],
    [
        'name' => 'Kelola User',
        'url' => route('admin.users.index'),
        'route' => 'admin.users.index',
        'icon' => 'people',
        'roles' => ['admin'],
    ],
    [
        'name' => 'Tipe Mobil',
        'url' => route('admin.carstype.index'),
        'route' => 'admin.carstype.index',
        'icon' => 'category',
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
        'name' => 'Riwayat Booking',
        'url' => route('admin.bookings.index'),
        'route' => 'admin.bookings.index',
        'icon' => 'receipt_long',
        'roles' => ['admin'],
    ],
    [
        'group' => 'User Menu',
        'roles' => ['user']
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
        'icon' => 'receipt_long',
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

<style>
.modern-sidebar {
  background: linear-gradient(180deg, #667eea 0%, #764ba2 100%) !important;
  box-shadow: 0 8px 32px rgba(102, 126, 234, 0.25) !important;
  border-radius: 20px !important;
  border: none !important;
}

.sidebar-header {
  padding: 2rem 1.5rem 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-logo {
  display: flex;
  align-items: center;
  gap: 1rem;
  text-decoration: none;
}

.logo-icon {
  width: 45px;
  height: 45px;
  background: rgba(255, 255, 255, 0.2);
  backdrop-filter: blur(10px);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
}

.logo-icon:hover {
  background: rgba(255, 255, 255, 0.3);
  transform: rotate(10deg) scale(1.05);
}

.logo-icon .material-symbols-rounded {
  font-size: 1.8rem;
  color: white;
  font-weight: 600;
}

.sidebar-brand-text {
  color: white !important;
  font-size: 1.3rem;
  font-weight: 700;
  letter-spacing: -0.5px;
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.menu-group-title {
  color: rgba(255, 255, 255, 0.7) !important;
  font-size: 0.7rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  padding: 1.5rem 1.5rem 0.5rem !important;
  margin: 0 !important;
}

.nav-item {
  margin: 0.25rem 0.75rem;
}

.nav-link {
  border-radius: 12px !important;
  padding: 0.75rem 1rem !important;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.nav-link::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.1) 100%);
  opacity: 0;
  transition: opacity 0.3s ease;
  border-radius: 12px;
}

.nav-link:hover::before {
  opacity: 1;
}

.nav-link:not(.active) {
  color: rgba(255, 255, 255, 0.85) !important;
}

.nav-link:not(.active):hover {
  color: white !important;
  background: rgba(255, 255, 255, 0.15) !important;
  transform: translateX(5px);
}

.nav-link.active {
  background: white !important;
  color: #667eea !important;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
  transform: translateX(5px);
}

.nav-link .material-symbols-rounded {
  font-size: 1.4rem !important;
  font-weight: 500;
  transition: transform 0.3s ease;
}

.nav-link:hover .material-symbols-rounded {
  transform: scale(1.1);
}

.nav-link.active .material-symbols-rounded {
  color: #667eea !important;
  font-weight: 600;
}

.nav-link-text {
  font-size: 0.95rem;
  font-weight: 600;
  letter-spacing: 0.3px;
}

.sidebar-divider {
  border-color: rgba(255, 255, 255, 0.1) !important;
  margin: 1rem 1.5rem !important;
}

.user-profile-section {
  padding: 1rem 1.5rem;
  margin: 1rem 0.75rem;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.user-avatar {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #fff 0%, #f0f0f0 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  color: #667eea;
  font-size: 1.1rem;
  margin-right: 0.75rem;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.user-info {
  flex: 1;
}

.user-name {
  color: white;
  font-weight: 600;
  font-size: 0.95rem;
  margin-bottom: 0.1rem;
}

.user-role {
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Scrollbar untuk sidebar */
.sidenav::-webkit-scrollbar {
  width: 6px;
}

.sidenav::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 10px;
}

.sidenav::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.3);
  border-radius: 10px;
}

.sidenav::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.5);
}
</style>

<aside class="sidenav modern-sidebar navbar navbar-vertical navbar-expand-xs border-0 my-3 fixed-start ms-4" id="sidenav-main">
  <!-- Header with Logo -->
  <div class="sidebar-header">
    <i class="fas fa-times p-3 cursor-pointer text-white opacity-7 position-absolute end-0 top-0 d-none d-xl-none" id="iconSidenav"></i>
    <a class="sidebar-logo" href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard') }}">
      <div class="logo-icon">
        <span class="material-symbols-rounded">directions_car</span>
      </div>
      <span class="sidebar-brand-text">ARZA Trans</span>
    </a>
  </div>



  <!-- Navigation Menu -->
  <div class="collapse navbar-collapse w-auto h-auto overflow-auto" id="sidenav-collapse-main">
    <ul class="navbar-nav">
      @foreach ($menus as $menu)
        {{-- Group --}}
        @if (isset($menu['group']) && in_array(auth()->user()->role, $menu['roles']))
          <li class="nav-item">
            <h6 class="menu-group-title">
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
              <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span class="material-symbols-rounded">{{ $menu['icon'] }}</span>
                <span class="nav-link-text">{{ $menu['name'] }}</span>
              </a>
            @else
              <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ $menu['url'] }}">
                <span class="material-symbols-rounded">{{ $menu['icon'] }}</span>
                <span class="nav-link-text">{{ $menu['name'] }}</span>
              </a>
            @endif
          </li>
        @endif
      @endforeach
    </ul>
  </div>
</aside>
