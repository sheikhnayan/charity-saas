@php
  $topbarUser = Auth::user();
  $topbarInitial = strtoupper(substr($topbarUser->name ?? 'A', 0, 1));
  $isAdminArea = ($portalType ?? 'admin') === 'admin';
@endphp

<header class="rb-topbar" id="layout-navbar">
  <div class="rb-topbar-left">
    <button
      type="button"
      class="rb-icon-btn d-xl-none"
      id="rbMobileMenuBtn"
      title="Open navigation"
      aria-label="Open navigation">
      <i class="bx bx-menu"></i>
    </button>

    <button
      type="button"
      class="rb-icon-btn d-none d-xl-inline-flex"
      id="rbSidebarCollapseBtn"
      title="Toggle sidebar"
      aria-label="Toggle sidebar">
      <i class="bx bx-dock-left"></i>
    </button>

    <div class="rb-search-wrap">
      <i class="bx bx-search rb-search-icon"></i>
      <input
        type="text"
        id="rbQuickSearch"
        class="rb-search-input"
        placeholder="Jump to page or setting..."
        autocomplete="off" />
      <span class="rb-search-kbd">Ctrl K</span>
      <div class="rb-search-dropdown" id="rbQuickSearchDropdown"></div>
    </div>
  </div>

  <div class="rb-topbar-right">
    @if($isAdminArea)
      <!-- Notifications Dropdown -->
      <div class="dropdown nav-item">
        <button
          type="button"
          class="rb-icon-btn"
          data-bs-toggle="dropdown"
          aria-expanded="false"
          title="Notifications"
          aria-label="Notifications">
          <i class="bx bx-bell"></i>
          <span class="rb-notif-badge" id="notification-badge">0</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" style="width: 340px; max-height: 420px; overflow-y: auto;">
          <li>
            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
              <span class="fw-semibold">Notifications</span>
              <a href="/admin/notification-settings" class="small text-muted">
                <i class="bx bx-cog me-1"></i>Settings
              </a>
            </div>
          </li>
          <li>
            <div id="notifications-list" class="px-2 py-2">
              <div class="text-center text-muted py-4">
                <i class="bx bx-bell-off fs-3 mb-1 d-block"></i>
                <small>No notifications yet</small>
              </div>
            </div>
          </li>
          <li class="border-top mt-1 pt-1">
            <a class="dropdown-item text-center py-2" href="javascript:void(0);" id="mark-all-read">
              <small>Mark all as read</small>
            </a>
          </li>
        </ul>
      </div>
    @endif

    <!-- Light / Dark Mode Switch -->
    <button
      type="button"
      class="rb-theme-toggle"
      id="rbThemeToggle"
      title="Switch Light / Dark Mode"
      aria-label="Switch Light / Dark Mode">
      <i class="bx bx-moon" id="rbThemeIcon"></i>
      <span class="rb-theme-label" id="rbThemeLabel">Dark</span>
    </button>

    <!-- User Profile Dropdown -->
    <div class="dropdown">
      <button
        type="button"
        class="rb-user-pill dropdown-toggle"
        id="rbUserMenu"
        data-bs-toggle="dropdown"
        aria-expanded="false">
        <span class="rb-user-avatar">{{ $topbarInitial }}</span>
        <span class="rb-user-name">{{ $topbarUser->name ?? 'Account' }}</span>
        <i class="bx bx-chevron-down text-muted" style="font-size: 0.95rem;"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="rbUserMenu" style="min-width: 220px;">
        <li class="px-3 py-2 border-bottom mb-1">
          <div class="fw-semibold text-truncate">{{ $topbarUser->name ?? 'Account' }}</div>
          <small class="text-muted text-truncate d-block">{{ $topbarUser->email ?? '' }}</small>
        </li>
        @if($isAdminArea)
          <li><a class="dropdown-item" href="/admins"><i class="bx bx-cog me-2"></i>General Settings</a></li>
          <li><a class="dropdown-item" href="/admins/change-password"><i class="bx bx-lock me-2"></i>Change Password</a></li>
        @else
          <li><a class="dropdown-item" href="/users/profile"><i class="bx bx-user me-2"></i>Profile</a></li>
          <li><a class="dropdown-item" href="{{ url('/') }}"><i class="bx bx-globe me-2"></i>View Website</a></li>
        @endif
        <li><hr class="dropdown-divider my-1"></li>
        <li><a class="dropdown-item text-danger" href="{{ url('/logout') }}"><i class="bx bx-power-off me-2"></i>Logout</a></li>
      </ul>
    </div>
  </div>
</header>
