<!doctype html>

<html
  lang="en"
  class="layout-menu-fixed layout-compact"
  data-assets-path="{{ asset('user/assets/') }}"
  data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Raise Builder</title>

    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @auth
    <meta name="user-id" content="{{ Auth::id() }}" />
    @endauth
    
    <!-- Firebase Configuration -->
    <meta name="firebase-api-key" content="{{ env('FIREBASE_API_KEY') }}">
    <meta name="firebase-auth-domain" content="{{ env('FIREBASE_AUTH_DOMAIN') }}">
    <meta name="firebase-project-id" content="{{ env('FIREBASE_PROJECT_ID') }}">
    <meta name="firebase-storage-bucket" content="{{ env('FIREBASE_STORAGE_BUCKET') }}">
    <meta name="firebase-messaging-sender-id" content="{{ env('FIREBASE_MESSAGING_SENDER_ID') }}">
    <meta name="firebase-app-id" content="{{ env('FIREBASE_APP_ID') }}">
    <meta name="firebase-vapid-key" content="{{ env('FIREBASE_VAPID_KEY') }}">

    <!-- PWA Manifest -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Fundably">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('user/assets/img/favicon/favicon.ico') }}" />

    @include('partials.backend-theme-init')

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="{{asset('user/assets/vendor/fonts/iconify-icons.css')}}" />
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{asset('user/assets/vendor/css/core.css')}}" />
    <link rel="stylesheet" href="{{asset('user/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
    <link rel="stylesheet" href="{{asset('user/assets/vendor/libs/apex-charts/apex-charts.css')}}" />

    <!-- Custom Fonts CSS (Dynamically generated from uploaded fonts) -->
    <link rel="stylesheet" href="{{ route('fonts.css') }}">

    <!-- Helpers & Config -->
    <script src="{{asset('user/assets/vendor/js/helpers.js')}}"></script>
    <script src="{{asset('user/assets/js/config.js')}}"></script>

    @stack('styles')
    <!-- Modern Executive Backend Design System -->
    <link rel="stylesheet" href="{{ asset('user/assets/css/modern-backend.css') }}?v={{ filemtime(public_path('user/assets/css/modern-backend.css')) }}" />
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="{{ url('/admins') }}" class="app-brand-link">
              <span class="rb-brand-mark">RB</span>
              <span class="app-brand-text demo menu-text fw-bold">Raise Builder</span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none" onclick="document.documentElement.classList.remove('layout-menu-expanded'); document.querySelector('.layout-wrapper')?.classList.remove('layout-menu-expanded');">
              <i class="bx bx-x align-middle" style="font-size: 1.25rem; color: #94a3b8;"></i>
            </a>
          </div>

          <div class="menu-divider mt-0"></div>

          {{-- <div class="menu-inner-shadow"></div> --}}

          <ul class="menu-inner py-1">
            <!-- Website Section -->
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Website</span>
            </li>
            <li class="menu-item {{ request()->is('admins/website*') ? 'active' : '' }}">
              <a href="/admins/website" class="menu-link">
                <i class="menu-icon tf-icons bx bx-globe"></i>
                <div class="text-truncate">Websites</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/page*') ? 'active' : '' }}">
              <a href="/admins/page" class="menu-link">
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div class="text-truncate">Pages</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/templates*') ? 'active' : '' }}">
              <a href="/admins/templates" class="menu-link">
                <i class="menu-icon tf-icons bx bx-layer"></i>
                <div class="text-truncate">Page Templates</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/menu') ? 'active' : '' }}">
              <a href="/admins/menu" class="menu-link">
                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                <div class="text-truncate">Header</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/menus*') ? 'active' : '' }}">
              <a href="{{ route('admin.menus.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-menu-alt-left"></i>
                <div class="text-truncate">Menu Builder</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/footer*') ? 'active' : '' }}">
              <a href="/admins/footer" class="menu-link">
                <i class="menu-icon tf-icons bx bx-dock-bottom"></i>
                <div class="text-truncate">Footer</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/newsletter*') ? 'active' : '' }}">
              <a href="/admins/newsletter" class="menu-link">
                <i class="menu-icon tf-icons bx bx-envelope"></i>
                <div class="text-truncate">Newsletter</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/comments*') ? 'active' : '' }}">
              <a href="/admins/comments" class="menu-link">
                <i class="menu-icon tf-icons bx bx-comment-detail"></i>
                <div class="text-truncate">Comments</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/student*') ? 'active' : '' }}">
              <a href="/admins/student" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div class="text-truncate">Registrations</div>
              </a>
            </li>

            <!-- Features Section -->
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Features</span>
            </li>
            <li class="menu-item {{ request()->is('admins/ticket*') ? 'active' : '' }}">
              <a href="/admins/ticket" class="menu-link">
                <i class="menu-icon tf-icons bx bx-purchase-tag"></i>
                <div class="text-truncate">Tickets</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/auction*') ? 'active' : '' }}">
              <a href="/admins/auction" class="menu-link">
                <i class="menu-icon tf-icons bx bx-trophy"></i>
                <div class="text-truncate">Auctions</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/sponsor*') ? 'active' : '' }}">
              <a href="/admins/sponsor" class="menu-link">
                <i class="menu-icon tf-icons bx bx-star"></i>
                <div class="text-truncate">Sponsors</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/teachers*') ? 'active' : '' }}">
              <a href="{{ route('admin.teachers.websites') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-check"></i>
                <div class="text-truncate">Teachers</div>
              </a>
            </li>

            <!-- Transactions Section -->
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Transactions</span>
            </li>
            <li class="menu-item {{ request()->is('admins/donation*') ? 'active' : '' }}">
              <a href="/admins/donation" class="menu-link">
                <i class="menu-icon tf-icons bx bx-transfer"></i>
                <div class="text-truncate">All Transactions</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/tax-list*') ? 'active' : '' }}">
              <a href="/admins/tax-list" class="menu-link">
                <i class="menu-icon tf-icons bx bx-file-find"></i>
                <div class="text-truncate">1099-K Tax</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/tax-receipt*') ? 'active' : '' }}">
              <a href="/admins/tax-receipt-list" class="menu-link">
                <i class="menu-icon tf-icons bx bx-receipt"></i>
                <div class="text-truncate">Tax Receipts</div>
              </a>
            </li>

            <!-- Reports & Analytics Section -->
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Reports &amp; Analytics</span>
            </li>
            <li class="menu-item {{ request()->is('analytics') && !request()->is('analytics/*') ? 'active' : '' }}">
              <a href="/analytics" class="menu-link">
                <i class="menu-icon tf-icons bx bx-line-chart"></i>
                <div class="text-truncate">Analytics</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('analytics/utm*') ? 'active' : '' }}">
              <a href="/analytics/utm" class="menu-link">
                <i class="menu-icon tf-icons bx bx-link-alt"></i>
                <div class="text-truncate">UTM Attribution</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('hotjar/heatmaps*') ? 'active' : '' }}">
              <a href="/hotjar/heatmaps" class="menu-link">
                <i class="menu-icon tf-icons bx bx-map"></i>
                <div class="text-truncate">Heatmaps</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('hotjar/recordings*') ? 'active' : '' }}">
              <a href="/hotjar/recordings" class="menu-link">
                <i class="menu-icon tf-icons bx bx-video-recording"></i>
                <div class="text-truncate">Session Recordings</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('qr-codes*') ? 'active' : '' }}">
              <a href="/qr-codes" class="menu-link">
                <i class="menu-icon tf-icons bx bx-qr"></i>
                <div class="text-truncate">QR Codes</div>
              </a>
            </li>

            <!-- Settings Section -->
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Settings</span>
            </li>
            <li class="menu-item {{ request()->is('admins') ? 'active' : '' }}">
              <a href="/admins" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div class="text-truncate">General Settings</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/payment') ? 'active' : '' }}">
              <a href="/admins/payment" class="menu-link">
                <i class="menu-icon tf-icons bx bx-credit-card"></i>
                <div class="text-truncate">Payment Settings</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/payout-methods*') ? 'active' : '' }}">
              <a href="/admins/payout-methods" class="menu-link">
                <i class="menu-icon tf-icons bx bx-wallet"></i>
                <div class="text-truncate">Payout Methods</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admin/dealmaker-settings*', 'admins/dealmaker-settings*') ? 'active' : '' }}">
              <a href="/admins/dealmaker-settings" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-alt"></i>
                <div class="text-truncate">Homepage Settings</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admin/notification-settings*') ? 'active' : '' }}">
              <a href="/admin/notification-settings" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bell"></i>
                <div class="text-truncate">Notifications</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admin/fonts*') ? 'active' : '' }}">
              <a href="{{ route('admin.fonts.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-font"></i>
                <div class="text-truncate">Fonts</div>
              </a>
            </li>
            <li class="menu-item {{ request()->is('admins/change-password*') ? 'active' : '' }}">
              <a href="/admins/change-password" class="menu-link">
                <i class="menu-icon tf-icons bx bx-lock"></i>
                <div class="text-truncate">Change Password</div>
              </a>
            </li>

            <li class="menu-item menu-logout-sticky">
              <a href="{{ url('/logout') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-power-off"></i>
                <div class="text-truncate">Logout</div>
              </a>
            </li>
          </ul>

        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Topbar -->
          @include('partials.backend-topbar', ['portalType' => 'admin'])
          <!-- / Topbar -->

          @yield('content')

        <!-- Footer -->
    <footer class="content-footer footer bg-footer-theme">
        <div class="container-xxl">
        </div>
    </footer>
    <!-- / Footer -->

    <div class="content-backdrop fade"></div>
    </div>
    <!-- Content wrapper -->
    </div>
    <!-- / Layout page -->
    </div>

          <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->

    <script src="{{asset('user/assets/vendor/libs/jquery/jquery.js')}}"></script>

    <script src="{{asset('user/assets/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{asset('user/assets/vendor/js/bootstrap.js')}}"></script>

    <script src="{{asset('user/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>

    <script src="{{asset('user/assets/vendor/js/menu.js')}}"></script>

    <!-- endbuild -->

    <!-- Custom Notification Styles -->
    <style>
    .badge-notifications {
        position: absolute;
        top: -5px;
        right: -8px;
        min-width: 18px;
        height: 18px;
        padding: 2px 5px;
        font-size: 10px;
        font-weight: 600;
        line-height: 14px;
    }
    
    .dropdown-menu .dropdown-item:hover {
        background-color: #f8f9fa;
    }
    
    .notification-unread {
        background-color: #f0f7ff;
    }
    </style>

    <!-- Vendors CSS -->
    <script src="{{asset('user/assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>

    <!-- Main JS -->

    <script src="{{asset('user/assets/js/main.js')}}"></script>

    <!-- Page JS -->
        <!-- Page JS -->
    <script src="{{asset('user/assets/js/dashboards-analytics.js')}}"></script>

    <!-- Push Notifications -->
    <script src="{{asset('js/push-notifications.js')}}"></script>
    
    <!-- Notification Bell Handler -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const notificationBadge = document.getElementById('notification-badge');
        const notificationsList = document.getElementById('notifications-list');
        const markAllReadBtn = document.getElementById('mark-all-read');
        
        // Exit if notification elements don't exist on this page
        if (!notificationBadge || !notificationsList || !markAllReadBtn) {
            return;
        }
        
        // Load unread count
        async function loadUnreadCount() {
            try {
                const response = await fetch('/api/notifications/unread-count', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    const count = data.unread_count || 0;
                    
                    if (count > 0) {
                        notificationBadge.textContent = count > 99 ? '99+' : count;
                        notificationBadge.style.display = 'block';
                    } else {
                        notificationBadge.style.display = 'none';
                    }
                }
            } catch (error) {
                console.error('Failed to load unread count:', error);
            }
        }
        
        // Load notification list
        async function loadNotifications() {
            try {
                const response = await fetch('/api/notifications/list?limit=10', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    
                    if (data.notifications && data.notifications.length > 0) {
                        notificationsList.innerHTML = '';
                        
                        data.notifications.forEach(notification => {
                            const notifItem = document.createElement('div');
                            notifItem.className = 'dropdown-item d-flex align-items-start p-3 ' + (notification.read_at ? '' : 'bg-light');
                            notifItem.style.cursor = 'pointer';
                            
                            const icon = getNotificationIcon(notification.type);
                            const timeAgo = formatTimeAgo(notification.created_at);
                            
                            notifItem.innerHTML = `
                                <div class="me-3">
                                    <i class="bx ${icon} bx-md text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 ${notification.read_at ? 'text-muted' : ''}">${notification.title}</h6>
                                    <p class="mb-1 small ${notification.read_at ? 'text-muted' : ''}">${notification.body}</p>
                                    <small class="text-muted">${timeAgo}</small>
                                </div>
                                ${!notification.read_at ? '<span class="badge bg-primary">New</span>' : ''}
                            `;
                            
                            notifItem.addEventListener('click', () => handleNotificationClick(notification));
                            notificationsList.appendChild(notifItem);
                        });
                    } else {
                        notificationsList.innerHTML = `
                            <div class="text-center text-muted py-4">
                                <i class="bx bx-bell-off bx-lg mb-2"></i>
                                <p class="mb-0">No notifications yet</p>
                            </div>
                        `;
                    }
                }
            } catch (error) {
                console.error('Failed to load notifications:', error);
            }
        }
        
        // Handle notification click
        async function handleNotificationClick(notification) {
            // Mark as read
            if (!notification.read_at) {
                try {
                    await fetch(`/api/notifications/${notification.id}/read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    
                    loadUnreadCount();
                    loadNotifications();
                } catch (error) {
                    console.error('Failed to mark as read:', error);
                }
            }
            
            // Navigate to URL if provided
            if (notification.data && notification.data.url) {
                window.location.href = notification.data.url;
            }
        }
        
        // Mark all as read
        markAllReadBtn.addEventListener('click', async function() {
            try {
                const response = await fetch('/api/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    loadUnreadCount();
                    loadNotifications();
                }
            } catch (error) {
                console.error('Failed to mark all as read:', error);
            }
        });
        
        // Helper functions
        function getNotificationIcon(type) {
            const icons = {
                'donation': 'bx-donate-heart',
                'auction_outbid': 'bx-gavel',
                'auction_won': 'bx-trophy',
                'goal_reached': 'bx-target-lock',
                'campaign_update': 'bx-news',
                'investment_milestone': 'bx-trending-up',
                'ticket_purchased': 'bx-receipt'
            };
            return icons[type] || 'bx-bell';
        }
        
        function formatTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);
            
            if (seconds < 60) return 'Just now';
            if (seconds < 3600) return `${Math.floor(seconds / 60)}m ago`;
            if (seconds < 86400) return `${Math.floor(seconds / 3600)}h ago`;
            if (seconds < 604800) return `${Math.floor(seconds / 86400)}d ago`;
            return date.toLocaleDateString();
        }
        
        // Load data on page load
        loadUnreadCount();
        
        // Reload when dropdown is opened
        const dropdownTrigger = notificationBadge.closest('.nav-item').querySelector('[data-bs-toggle="dropdown"]');
        if (dropdownTrigger) {
            dropdownTrigger.addEventListener('click', function() {
                loadNotifications();
            });
        }
        
        // Refresh every 30 seconds
        setInterval(loadUnreadCount, 30000);
    });
    </script>
    
    <!-- PWA Install Prompt -->
    <script>
        let deferredPrompt;
        
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            
            // Show install button/banner (you can customize this)
            console.log('PWA install prompt available');
        });
        
        window.addEventListener('appinstalled', () => {
            console.log('PWA was installed');
            deferredPrompt = null;
        });
    </script>

    <!-- Custom Fonts for CKEditor -->
    <script src="{{ asset('js/ckeditor-custom-fonts.js') }}"></script>

    <!-- Modern Backend UI Controller -->
    <script src="{{ asset('user/assets/js/modern-backend.js') }}?v={{ filemtime(public_path('user/assets/js/modern-backend.js')) }}"></script>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>

    @stack('scripts')
  </body>
</html>

