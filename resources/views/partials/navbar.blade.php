<style>
.modern-navbar {
  background: rgba(255, 255, 255, 0.95) !important;
  backdrop-filter: blur(20px);
  border-radius: 15px !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
  margin: 1rem 1.5rem !important;
  padding: 0.75rem 1.5rem !important;
  position: relative;
  z-index: 1040;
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

.notification-bell-icon {
  cursor: pointer;
  transition: all 0.3s ease;
}

.notification-bell-icon:hover {
  transform: scale(1.1) rotate(15deg);
}

.dropdown-menu.notification-dropdown {
  animation: slideDown 0.3s ease;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.notification-item:hover {
  background-color: rgba(102, 126, 234, 0.05);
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
        <!-- Notification Bell (Admin Only) -->
        @if(auth()->user()->role === 'admin')
        <li class="nav-item dropdown pe-3" style="position: relative; z-index: 1050;">
          <a href="#" class="nav-link position-relative notification-bell-icon" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 0.5rem;">
            <span class="material-symbols-outlined" style="font-size: 28px; color: #667eea; font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;">
              notifications
            </span>
            <span class="badge bg-danger position-absolute" id="notificationBadge" style="display: none; font-size: 0.65rem; padding: 0.25rem 0.4rem; top: 4px; right: 4px; border-radius: 10px;">
              0
            </span>
          </a>
          
          <ul class="dropdown-menu dropdown-menu-end shadow-lg notification-dropdown" aria-labelledby="notificationDropdown" style="min-width: 340px; max-height: 450px; overflow-y: auto; z-index: 1060; border-radius: 12px; border: none; margin-top: 0.5rem;">
            <li class="dropdown-header d-flex justify-content-between align-items-center">
              <span style="font-weight: 600;">Notifications</span>
              <a href="#" id="markAllRead" class="text-primary" style="font-size: 0.75rem; text-decoration: none;">Mark all read</a>
            </li>
            <li><hr class="dropdown-divider"></li>
            
            <div id="notificationList">
              <li class="text-center py-3">
                <span class="text-muted" style="font-size: 0.85rem;">No new notifications</span>
              </li>
            </div>
            
            <li><hr class="dropdown-divider"></li>
            <li class="text-center">
              <a class="dropdown-item" href="{{ route('admin.notifications.index') }}" style="color: #667eea; font-weight: 600;">View All Notifications</a>
            </li>
          </ul>
        </li>
        @endif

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

@if(auth()->user()->role === 'admin')
<script>
// Notification System
let notificationCheckInterval;

document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
    
    // Check for new notifications every 30 seconds
    notificationCheckInterval = setInterval(loadNotifications, 30000);
    
    // Mark all as read
    document.getElementById('markAllRead').addEventListener('click', function(e) {
        e.preventDefault();
        markAllAsRead();
    });
});

function loadNotifications() {
    fetch('{{ route("admin.notifications.unreadCount") }}')
        .then(response => response.json())
        .then(data => {
            const badge = document.getElementById('notificationBadge');
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }
        });
    
    // Load recent notifications for dropdown
    fetch('{{ route("admin.notifications.recent") }}')
        .then(response => response.json())
        .then(notifications => {
            const notificationList = document.getElementById('notificationList');
            
            if (notifications.length === 0) {
                notificationList.innerHTML = `
                    <li class="text-center py-3">
                        <span class="text-muted" style="font-size: 0.85rem;">No new notifications</span>
                    </li>
                `;
                return;
            }
            
            let html = '';
            notifications.forEach(notification => {
                const iconColor = getColorClass(notification.color);
                html += `
                    <li>
                        <a class="dropdown-item notification-item" href="#" onclick="markAsReadAndRedirect(${notification.id}, '${notification.url}'); return false;" style="white-space: normal; padding: 0.75rem 1rem;">
                            <div class="d-flex align-items-start">
                                <span class="material-symbols-outlined me-2" style="font-size: 20px; color: ${iconColor};">
                                    ${notification.icon || 'notifications'}
                                </span>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; font-size: 0.85rem; color: #2d3748;">${notification.title}</div>
                                    <div style="font-size: 0.75rem; color: #718096; margin-top: 0.25rem;">${notification.message}</div>
                                    <div style="font-size: 0.7rem; color: #a0aec0; margin-top: 0.25rem;">${timeAgo(notification.created_at)}</div>
                                </div>
                            </div>
                        </a>
                    </li>
                `;
            });
            
            notificationList.innerHTML = html;
        });
}

function markAsReadAndRedirect(notificationId, url) {
    fetch(`/admin/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(() => {
        if (url && url !== 'null') {
            window.location.href = url;
        } else {
            loadNotifications();
        }
    });
}

function markAllAsRead() {
    fetch('{{ route("admin.notifications.markAllAsRead") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(() => {
        loadNotifications();
    });
}

function getColorClass(color) {
    const colors = {
        'blue': '#667eea',
        'green': '#48bb78',
        'red': '#f56565',
        'yellow': '#ecc94b',
        'purple': '#9f7aea',
        'gray': '#718096'
    };
    return colors[color] || colors['gray'];
}

function timeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);
    
    if (seconds < 60) return 'Just now';
    if (seconds < 3600) return Math.floor(seconds / 60) + ' minutes ago';
    if (seconds < 86400) return Math.floor(seconds / 3600) + ' hours ago';
    if (seconds < 604800) return Math.floor(seconds / 86400) + ' days ago';
    return date.toLocaleDateString();
}
</script>
@endif
