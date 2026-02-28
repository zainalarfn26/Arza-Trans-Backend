<style>
.modern-navbar {
  background: rgba(255, 255, 255, 0.95) !important;
  backdrop-filter: blur(20px);
  border-radius: 15px !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
  margin: 1rem 1.5rem !important;
  padding: 0.75rem 1.5rem !important;
}

.navbar-title {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  font-size: 1.5rem;
  font-weight: 700;
  margin: 0;
}

.breadcrumb-modern {
  background: none;
  padding: 0;
  margin: 0;
}

.breadcrumb-modern .breadcrumb-item {
  color: #718096;
  font-size: 0.85rem;
}

.breadcrumb-modern .breadcrumb-item.active {
  color: #667eea;
  font-weight: 600;
}

.navbar-user-section {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.user-info-navbar {
  text-align: right;
}

.user-name-navbar {
  font-weight: 600;
  color: #2d3748;
  font-size: 0.9rem;
  line-height: 1.2;
}

.user-role-navbar {
  color: #718096;
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.user-avatar-navbar {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 700;
  font-size: 1rem;
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.mobile-menu-toggle {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  border-radius: 10px;
  padding: 0.5rem 0.75rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.mobile-menu-toggle:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.sidenav-toggler-line {
  background: white !important;
  height: 2px !important;
  margin: 3px 0;
  width: 20px;
  border-radius: 2px;
}
</style>

<nav class="navbar modern-navbar navbar-main navbar-expand-lg" id="navbarBlur" data-scroll="false">
  <div class="container-fluid py-1 px-0">
    <nav aria-label="breadcrumb">
      <h5 class="navbar-title">@yield('title', 'Dashboard')</h5>
      <ol class="breadcrumb breadcrumb-modern">
        <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Dashboard')</li>
      </ol>
    </nav>

    <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
      <div class="ms-md-auto pe-md-3 d-flex align-items-center">
      </div>

      <ul class="navbar-nav justify-content-end align-items-center">
        <!-- User Info (Desktop) -->
        <li class="nav-item d-none d-lg-flex navbar-user-section">
          <div class="user-info-navbar">
            <div class="user-name-navbar">{{ auth()->user()->name }}</div>
            <div class="user-role-navbar">{{ auth()->user()->role }}</div>
          </div>
          <div class="user-avatar-navbar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </div>
        </li>

        <!-- Mobile Menu Toggle -->
        <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
          <a href="#" class="nav-link text-body p-0 mobile-menu-toggle" id="iconNavbarSidenav">
            <div class="sidenav-toggler-inner">
              <i class="sidenav-toggler-line"></i>
              <i class="sidenav-toggler-line"></i>
              <i class="sidenav-toggler-line"></i>
            </div>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
