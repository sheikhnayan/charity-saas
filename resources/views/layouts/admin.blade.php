<!doctype html>
<html
  lang="en"
  class="layout-menu-fixed layout-compact"
  data-assets-path="{{ asset('user/assets/') }}"
  data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @auth
    <meta name="user-id" content="{{ Auth::id() }}" />
    @endauth
    
    <title>{{ config('app.name') }} - Admin</title>
    <meta name="description" content="" />
    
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

    <!-- Custom Fonts CSS -->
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

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Site Settings</span></li>

            <li class="menu-item {{ request()->is('admins') ? 'active' : '' }}">
                <a href="{{ url('/admins') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-cog"></i><div data-i18n="Settings">Settings</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/payment') ? 'active' : '' }}">
                <a href="{{ route('admin.payment.setting') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-credit-card"></i><div data-i18n="Payment Setting">Payment Setting</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/payout-methods') ? 'active' : '' }}">
                <a href="{{ route('admin.payment-method') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-wallet"></i><div data-i18n="Payout Methods">Payout Methods</div></a>
            </li>

            <li class="menu-item {{ request()->is('admin/dealmaker-settings') ? 'active' : '' }}">
                <a href="{{ route('dealmaker.admin.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-home"></i><div data-i18n="Homepage Settings">Homepage Settings</div></a>
            </li>

            <li class="menu-item {{ request()->is('admin/notification-settings') ? 'active' : '' }}">
                <a href="{{ route('admin.notification-settings') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-bell"></i><div data-i18n="Notifications">Notifications</div></a>
            </li>

            <li class="menu-item {{ request()->is('admin/fonts*') ? 'active' : '' }}">
                <a href="{{ route('admin.fonts.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-font"></i><div data-i18n="Fonts">Fonts</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/website') ? 'active' : '' }}">
                <a href="{{ route('admin.website.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-globe"></i><div data-i18n="Website">Website</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/ticket') ? 'active' : '' }}">
                <a href="{{ route('admin.ticket.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-support"></i><div data-i18n="Ticket">Ticket</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/auction') ? 'active' : '' }}">
                <a href="{{ route('admin.auction') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-badge-check"></i><div data-i18n="Auction">Auction</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/sponsor') ? 'active' : '' }}">
                <a href="{{ route('admin.sponsor.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-user-check"></i><div data-i18n="Sponsor">Sponsor</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/page') ? 'active' : '' }}">
                <a href="{{ route('admin.page.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-file"></i><div data-i18n="Page">Page</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/templates*') ? 'active' : '' }}">
                <a href="{{ route('admin.templates.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-file-blank"></i><div data-i18n="Page Templates">Page Templates</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/menu') ? 'active' : '' }}">
                <a href="{{ url('/admins/menu') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-layout"></i><div data-i18n="Header">Header</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/footer') ? 'active' : '' }}">
                <a href="{{ url('/admins/footer') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-layout"></i><div data-i18n="Footer">Footer</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/newsletter*') ? 'active' : '' }}">
                <a href="{{ route('admin.newsletter') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-envelope"></i><div data-i18n="Newsletter">Newsletter</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/comments') ? 'active' : '' }}">
                <a href="{{ route('admin.comments') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-comment-detail"></i><div data-i18n="Comments">Comments</div></a>
            </li>

            <li class="menu-item {{ request()->is('admins/change-password') ? 'active' : '' }}">
                <a href="{{ route('admin.change-password') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-lock"></i><div data-i18n="Change Password">Change Password</div></a>
            </li>

            <li class="menu-header small text-uppercase"><span class="menu-header-text">Reports</span></li>

            <li class="menu-item {{ request()->is('analytics') || request()->is('analytics/*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons bx bx-chart"></i><div data-i18n="Analytics">Analytics</div></a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->is('analytics') && !request()->is('analytics/*') ? 'active' : '' }}"><a href="{{ route('analytics.dashboard') }}" class="menu-link"><div data-i18n="Dashboard">Dashboard</div></a></li>
                    <li class="menu-item {{ request()->is('analytics/utm') ? 'active' : '' }}"><a href="{{ route('analytics.utm') }}" class="menu-link"><div data-i18n="UTM Attribution">UTM Attribution</div></a></li>
                    <li class="menu-item {{ request()->is('analytics/referrer') ? 'active' : '' }}"><a href="{{ route('analytics.referrer') }}" class="menu-link"><div data-i18n="Referrer Analytics">Referrer Analytics</div></a></li>
                </ul>
            </li>

            <li class="menu-item {{ request()->is('qr-codes*') ? 'active' : '' }}"><a href="{{ route('admin.qr.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-qr"></i><div data-i18n="QR Codes">QR Codes</div></a></li>

            <li class="menu-item {{ request()->is('fraud*') ? 'active' : '' }}"><a href="{{ route('fraud.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-shield-alt-2"></i><div data-i18n="Fraud Detection">Fraud Detection</div></a></li>

            <li class="menu-item {{ request()->is('hotjar*') || request()->is('heatmaps*') || request()->is('recordings*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons bx bx-map"></i><div data-i18n="User Behavior">User Behavior</div></a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->is('hotjar/heatmaps') ? 'active' : '' }}"><a href="{{ route('hotjar.heatmaps') }}" class="menu-link"><div data-i18n="Heatmaps">Heatmaps</div></a></li>
                    <li class="menu-item {{ request()->is('hotjar/recordings') ? 'active' : '' }}"><a href="{{ route('hotjar.recordings') }}" class="menu-link"><div data-i18n="Session Recordings">Session Recordings</div></a></li>
                </ul>
            </li>

            <li class="menu-item {{ request()->is('admins/donation') ? 'active' : '' }}"><a href="{{ route('admin.donation') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-transfer"></i><div data-i18n="Transactions">Transactions</div></a></li>

            <li class="menu-item {{ request()->is('admins/tax-list') ? 'active' : '' }}"><a href="{{ route('admin.tax.list') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-file-find"></i><div data-i18n="1099-K Tax">1099-K Tax</div></a></li>

            <li class="menu-item {{ request()->is('admins/tax-receipt') ? 'active' : '' }}"><a href="{{ route('admin.tax-receipt.list') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-receipt"></i><div data-i18n="Tax Receipt">Tax Receipt</div></a></li>

            <li class="menu-item {{ request()->is('admins/student') ? 'active' : '' }}"><a href="{{ route('admin.student') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-group"></i><div data-i18n="Registrations">Registrations</div></a></li>
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Topbar -->
          @include('partials.backend-topbar', ['portalType' => 'admin'])
          <!-- / Topbar -->
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              @if(session('success'))
                  <div class="alert alert-success alert-dismissible" role="alert">
                      {{ session('success') }}
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
              @endif
              
              @if(session('error'))
                  <div class="alert alert-danger alert-dismissible" role="alert">
                      {{ session('error') }}
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
              @endif
              
              @yield('content')
            </div>
            <!-- / Content -->

     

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
    <script src="{{asset('user/assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
    <script src="{{asset('user/assets/js/main.js')}}"></script>
    <script src="{{asset('user/assets/js/dashboards-analytics.js')}}"></script>
    <script src="{{asset('js/ckeditor-custom-fonts.js')}}"></script>
    <script src="{{ asset('user/assets/js/modern-backend.js') }}?v={{ filemtime(public_path('user/assets/js/modern-backend.js')) }}"></script>
    
    @stack('scripts')
  </body>
</html>
