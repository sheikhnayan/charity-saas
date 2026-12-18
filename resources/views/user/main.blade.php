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

    @if(Auth::check() && Auth::user()->role == 'parents')
    <style>
      .parent-portal-locked {
        pointer-events: none;
        user-select: none;
      }
      #parent-portal-loader {
        position: fixed;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
      }
      #parent-portal-loader .loader-overlay {
        position: absolute;
        inset: 0;
        background: rgba(2, 6, 23, 0.65);
        backdrop-filter: blur(4px);
      }
      #parent-portal-loader .loader-container {
        position: relative;
        z-index: 1;
        background: var(--rb-surface);
        color: var(--rb-text);
        border: 1px solid var(--rb-border);
        padding: 32px;
        border-radius: 14px;
        max-width: 520px;
        width: calc(100% - 40px);
        text-align: center;
        box-shadow: var(--rb-shadow-md);
      }
    </style>
    @endif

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
            <a href="/users/donation" class="app-brand-link">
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

              <li class="menu-item menu-back-home">
                <a href="{{ url('/') }}" class="menu-link">
                  <i class="menu-icon tf-icons bx bx-globe"></i>
                  <div class="text-truncate">Back to Website</div>
                </a>
              </li>


                @if (Auth::user()->role != 'user')
                @if (Auth::user()->role != 'parents' && Auth::user()->role != 'parent' && Auth::user()->role != 'Parents')
                <!-- Dashboard -->
                <li class="menu-header small text-uppercase ">
                  <span class="menu-header-text">
                    Dashboard
                  </span>
                </li>
                <li class="menu-item {{ request()->is('users') ? 'active' : '' }}">
                  <a
                  href="/users"
                  class="menu-link">
                  <i class="menu-icon tf-icons bx bx-home"></i>
                  <div class="text-truncate" data-i18n="Email">
                    Dashboard
                  </div>
                  </a>
                </li>
                @endif
                <!-- Information -->
                <li class="menu-header small text-uppercase ">
                    <span class="menu-header-text">Information</span>
                </li>
                <li class="menu-item {{ request()->is('users/profile') ? 'active' : '' }}" id="profile-menu-item">
                    <a
                    href="/users/profile"
                    class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user-circle"></i>
                    <div class="text-truncate" data-i18n="Email">
                        @if(Auth::user()->role == 'parents')
                        Your Profile
                        @else
                        Profile
                        @endif
                    </div>
                    </a>
                </li>
                @if (Auth::user()->role == 'user' || Auth::user()->role == 'group_leader' || Auth::user()->role == 'parent' || Auth::user()->role == 'Parents' || Auth::user()->role == 'parents')
                <li class="menu-item {{ request()->is('users/student') ? 'active' : '' }}" id="students-menu-item">
                    <a
                    href="/users/student"
                    class="menu-link">
                    <i class="menu-icon tf-icons bx bx bx-group"></i>
                    <div class="text-truncate" data-i18n="Email">
                        @if (Auth::user()->role == 'user')
                        {{ Auth::user()->setting->participant_name }}
                        @elseif (Auth::user()->role == 'parents')
                        Participants
                        @else
                        Group Member
                        @endif
                    </div>
                    </a>
                </li>
              @endif
            @endif


              <!-- Reports -->
              @if (Auth::user()->role != 'parents')
            <li class="menu-header small text-uppercase ">
                <span class="menu-header-text">Reports</span>
              </li>
              <li class="menu-item {{ request()->is('users/donation') ? 'active' : '' }}">
                <a
                  href="/users/donation"
                  class="menu-link">
                  <i class="menu-icon tf-icons bx bx-transfer"></i>
                  <div class="text-truncate" data-i18n="Email">Transactions</div>
                </a>
              </li>
              @endif

              <!-- Payments (Parents Only) -->
              @if (Auth::user()->role == 'parents')
              <li class="menu-header small text-uppercase ">
                <span class="menu-header-text">Donations</span>
              </li>
              <li class="menu-item {{ request()->is('users/donation') ? 'active' : '' }}" id="donation-menu-item">
                <a
                  href="/users/donation"
                  class="menu-link">
                  <i class="menu-icon tf-icons bx bx-transfer"></i>
                  <div class="text-truncate" data-i18n="Email">Received</div>
                </a>
              </li>
              <li class="menu-item {{ request()->is('users/payments') ? 'active' : '' }}" id="payments-menu-item">
                <a
                  href="/users/payments"
                  class="menu-link">
                  <i class="menu-icon tf-icons bx bx-credit-card"></i>
                  <div class="text-truncate" data-i18n="Email">Paid</div>
                </a>
              </li>
              @endif
            @if (Auth::user()->role == 'user')
                <!-- Setting -->
                <li class="menu-header small text-uppercase ">
                    <span class="menu-header-text">Site Settings</span>
                </li>

                <li class="menu-item {{ request()->is('users/setting') ? 'active' : '' }}">
                    <a
                    href="/users/setting"
                    class="menu-link">
                    <i class="menu-icon tf-icons bx bx-cog"></i>
                    <div class="text-truncate" data-i18n="Email">Settings</div>
                    </a>
                </li>

                @if(Auth::user()->website_id)
                <li class="menu-item {{ request()->is('users/website/edit/*') ? 'active' : '' }}">
                  <a
                  href="{{ route('users.website.edit', Auth::user()->website_id) }}"
                  class="menu-link">
                  <i class="menu-icon tf-icons bx bx-globe"></i>
                  <div class="text-truncate" data-i18n="Website">Website Settings</div>
                  </a>
                </li>
                @endif

                <li class="menu-item {{ request()->is('users/notifications') ? 'active' : '' }}">
                    <a
                    href="/users/notifications"
                    class="menu-link">
                    <i class="menu-icon tf-icons bx bx-bell"></i>
                    <div class="text-truncate" data-i18n="Email">Notifications</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->is('users/tax') ? 'active' : '' }}">
                    <a
                    href="/users/tax"
                    class="menu-link">
                    <i class="menu-icon tf-icons bx bx-file-find"></i>
                    <div class="text-truncate" data-i18n="Email">1099-K Tax</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->is('users/tax-receipt') ? 'active' : '' }}">
                    <a
                    href="/users/tax-receipt"
                    class="menu-link">
                    <i class="menu-icon tf-icons bx bx-receipt"></i>
                    <div class="text-truncate" data-i18n="Email">Tax Receipt</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->is('users/direct_deposit') ? 'active' : '' }}">
                        <a
                        href="/users/direct_deposit"
                        class="menu-link">
                        <i class="menu-icon tf-icons bx bx-credit-card"></i>
                        <div class="text-truncate" data-i18n="Email">Direct Deposit Settings</div>
                        </a>
                </li>

                <li class="menu-item {{ request()->is('users/mailed_deposit') ? 'active' : '' }}">
                        <a
                        href="/users/mailed_deposit"
                        class="menu-link">
                        <i class="menu-icon tf-icons bx bx-envelope"></i>
                        <div class="text-truncate" data-i18n="Email">Mailed Check Settings</div>
                        </a>
                </li>

                <li class="menu-item {{ request()->is('users/wire_transfer') ? 'active' : '' }}">
                        <a
                        href="/users/wire_transfer"
                        class="menu-link">
                        <i class="menu-icon tf-icons bx bx-wallet"></i>
                        <div class="text-truncate" data-i18n="Email">Wire Transfer Setting</div>
                        </a>
                </li>
            @endif

            
            @if(auth()->user()->role !== 'individual' && auth()->user()->role !== 'parents')
            @if (auth()->user()->role !== 'user')
            <!-- Analytics -->
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Analytics</span>
              </li>
                <li class="menu-item {{ request()->is('users/analytics') || request()->is('users/analytics/*') ? 'active open' : '' }}">
                  <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-chart"></i>
                    <div class="text-truncate">Analytics</div>
                  </a>
                  <ul class="menu-sub">
                    <li class="menu-item {{ request()->is('users/analytics') && !request()->is('users/analytics/*') ? 'active' : '' }}">
                      <a href="/users/analytics" class="menu-link">
                        <div class="text-truncate">Dashboard</div>
                      </a>
                    </li>
                    <li class="menu-item {{ request()->is('users/analytics/utm') ? 'active' : '' }}">
                      <a href="/users/analytics/utm" class="menu-link">
                        <div class="text-truncate">UTM Attribution</div>
                      </a>
                    </li>
                  </ul>
                </li>
                

                <li class="menu-item {{ request()->is('users/qr-codes*') ? 'active' : '' }}">
                  <a href="/users/qr-codes" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-qr"></i>
                    <div class="text-truncate">QR Codes</div>
                  </a>
                </li>

                <!-- User Behavior -->
                <li class="menu-item {{ request()->is('users/hotjar*') || request()->is('users/heatmaps*') || request()->is('users/recordings*') ? 'active open' : '' }}">
                  <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-map"></i>
                    <div class="text-truncate">User Behavior</div>
                  </a>
                  <ul class="menu-sub">
                    <li class="menu-item {{ request()->is('users/hotjar/heatmaps') ? 'active' : '' }}">
                      <a href="/users/hotjar/heatmaps" class="menu-link">
                        <div class="text-truncate">Heatmaps</div>
                      </a>
                    </li>
                    <li class="menu-item {{ request()->is('users/hotjar/recordings') ? 'active' : '' }}">
                      <a href="/users/hotjar/recordings" class="menu-link">
                        <div class="text-truncate">Session Recordings</div>
                      </a>
                    </li>
                  </ul>
                </li>
              @endif


              <!-- User Management -->
              <li class="menu-header small text-uppercase">
                <span class="menu-header-text">User Management</span>
              </li>

              <li class="menu-item {{ request()->is('users/manage-users*') ? 'active' : '' }}">
                <a href="/users/manage-users" class="menu-link">
                  <i class="menu-icon tf-icons bx bx-user"></i>
                  <div class="text-truncate">Users</div>
                </a>
              </li>
              @if (auth()->user()->role !== 'user')
                <li class="menu-item {{ request()->is('users/roles*') ? 'active' : '' }}">
                  <a href="/users/roles" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-shield-alt-2"></i>
                    <div class="text-truncate">Roles</div>
                  </a>
                </li>

                <li class="menu-item {{ request()->is('users/permissions*') ? 'active' : '' }}">
                  <a href="/users/permissions" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-check-shield"></i>
                    <div class="text-truncate">Permissions</div>
                  </a>
                </li>
              @endif
              @endif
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
          @include('partials.backend-topbar', ['portalType' => 'user'])
          <!-- / Topbar -->

          <!-- Success/Error Alerts -->
          @if(session('success'))
          <div class="container-xxl mt-3">
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
              <div class="d-flex align-items-center gap-2">
                <i class="bx bx-check-circle fs-5"></i>
                <div>
                  <strong>Success!</strong> {{ session('success') }}
                </div>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          </div>
          @endif

          @if(session('error'))
          <div class="container-xxl mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <div class="d-flex align-items-center gap-2">
                <i class="bx bx-x-circle fs-5"></i>
                <div>
                  <strong>Error!</strong> {{ session('error') }}
                </div>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          </div>
          @endif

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

    <!-- Vendors JS -->
    <script src="{{asset('user/assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>

    <!-- Main JS -->

    <script src="{{asset('user/assets/js/main.js')}}"></script>

    <!-- Page JS -->
    <script src="{{asset('user/assets/js/dashboards-analytics.js')}}"></script>

    <!-- Push Notifications -->
    <script src="{{asset('js/push-notifications.js')}}"></script>
    @stack('scripts')
    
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

    <!-- Add Participant Modal (Parents) - Available on All Pages -->
    @if(Auth::user() && Auth::user()->role === 'parents')
    <div class="modal fade" id="addStudentModal" tabindex="-1" style="margin-top: 70px;" aria-labelledby="addStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="margin-top: 20px !important">
            <div class="modal-content">
                <form action="{{ route('parent.add-student') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addStudentModalLabel">Add Participant</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                        <div class="mb-3">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                            <div class="form-text">Credentials are automatically generated for system use only and are not shared or tracked outside the fundraiser.</div>
                        </div>
                        <div class="mb-3">
                            <label for="teacher_id" class="form-label">Select Teacher <span class="text-danger">*</span></label>
                            <select class="form-select teacher-select" id="teacher_id" name="teacher_id" required>
                                <option value="">Loading teachers...</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="modal_goal" class="form-label">Fundraising Goal</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="modal_goal" name="goal" min="0" step="0.01">
                                <span class="input-group-text">.00 USD</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="modal_tshirt_size" class="form-label">T-Shirt Size</label>
                            <select class="form-select" id="modal_tshirt_size" name="tshirt_size">
                                <option value="">Select a size</option>
                              <option value="Youth XS">Youth XS</option>
                              <option value="Youth Small">Youth Small</option>
                              <option value="Youth Medium">Youth Medium</option>
                              <option value="Youth Large">Youth Large</option>
                                <option value="Adult Small">Adult Small</option>
                                <option value="Adult Medium">Adult Medium</option>
                                <option value="Adult Large">Adult Large</option>
                              <option value="Adult XL">Adult XL</option>
                              <option value="Adult XXL">Adult XXL</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="modal_description" class="form-label">Profile Description</label>
                            <textarea class="form-control" id="modal_description" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="modal_photo" class="form-label">Upload Photo</label>
                            <input class="form-control" type="file" id="modal_photo" name="photo" accept="image/png, image/gif, image/jpeg, image/jpg, image/pjpeg">
                            <div class="form-text">Maximum file size: <strong>5MB</strong> | Accepted formats: <strong>JPG, JPEG, PNG, GIF</strong> | Recommended: Square format</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Student</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @if(Auth::check() && Auth::user()->role == 'parents')
    <!-- Parent Portal Processing Loader -->
    <div id="parent-portal-loader" aria-hidden="true">
      <div class="loader-overlay"></div>
      <div class="loader-container">
        <div class="loader-content">
          <div class="spinner-border text-primary mb-4" role="status">
            <span class="visually-hidden">Processing...</span>
          </div>
          <h3 class="mb-3">Processing</h3>
          <p class="loader-message">Please wait while your request is being completed...</p>
          <div class="loader-warnings mt-4">
            <p class="warning-item"><i class="fas fa-exclamation-circle me-2"></i> Do not refresh the page</p>
            <p class="warning-item"><i class="fas fa-exclamation-circle me-2"></i> Do not close this window</p>
            <p class="warning-item"><i class="fas fa-exclamation-circle me-2"></i> Do not navigate away</p>
          </div>
          <p class="loader-subtext mt-4">This may take a few moments...</p>
        </div>
      </div>
    </div>
    @endif

    <script>
      @if(Auth::check() && Auth::user()->role == 'parents')
      function showParentPortalLoader() {
        const loader = document.getElementById('parent-portal-loader');
        if (loader) {
          loader.style.display = 'flex';
        }
        document.body.classList.add('parent-portal-locked');
      }

      document.addEventListener('submit', function(event) {
        const form = event.target;
        if (!form) return;
        // Only handle real form submissions (not prevented)
        showParentPortalLoader();
      }, true);

      document.addEventListener('click', function(event) {
        if (!document.body.classList.contains('parent-portal-locked')) return;
        const link = event.target.closest('a');
        if (link) {
          event.preventDefault();
        }
      }, true);
      @endif

      // Populate teachers dropdown dynamically via API
      function loadTeachersForModal() {
        const teacherSelect = document.getElementById('teacher_id');
        if (!teacherSelect) return;

        fetch('/api/teachers')
          .then(response => response.json())
          .then(data => {
            console.log('📚 Teachers loaded:', data);

            const stripPrefix = (name) => {
              if (!name) return '';
              return name.replace(/^(Mr|Ms|Mrs|Dr)\.?\s*/i, '');
            };
            
            // Clear existing options except placeholder
            while (teacherSelect.options.length > 1) {
              teacherSelect.remove(1);
            }
            
            // Add teachers from API
            if (data.teachers && data.teachers.length > 0) {
              data.teachers
                .slice()
                .sort((a, b) => stripPrefix(a.name).localeCompare(stripPrefix(b.name), undefined, { sensitivity: 'base' }))
                .forEach(teacher => {
                const option = document.createElement('option');
                option.value = teacher.id;
                option.textContent = teacher.name;
                teacherSelect.appendChild(option);
              });
              
              // Update placeholder
              teacherSelect.options[0].textContent = 'Choose a teacher';
              console.log('✅ Teachers populated:', data.teachers.length);
            } else {
              teacherSelect.options[0].textContent = 'No teachers available';
            }
          })
          .catch(error => {
            console.error('❌ Error loading teachers:', error);
            teacherSelect.options[0].textContent = 'Error loading teachers';
          });
      }

      // Load teachers when modal is opened
      const addStudentModal = document.getElementById('addStudentModal');
      if (addStudentModal) {
        addStudentModal.addEventListener('show.bs.modal', loadTeachersForModal);
      }

      // Also load on page load for immediate access
      document.addEventListener('DOMContentLoaded', function() {
        loadTeachersForModal();
        
        // Reset form and close modal after successful submission
        const addStudentForm = document.querySelector('form[action="{{ route('parent.add-student') }}"]');
        if (addStudentForm) {
          // Listen for modal close - which happens after page reload with success
          addStudentModal?.addEventListener('hide.bs.modal', function() {
            // Clear form when modal closes (after page reload with success message)
            if (session('success')) {
              addStudentForm.reset();
              const teacherSelect = document.getElementById('teacher_id');
              if (teacherSelect) {
                teacherSelect.value = '';
              }
            }
          });
        }
      });

      document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-bs-target="#addStudentModal"]');
        if (!trigger) return;

        const modalEl = document.getElementById('addStudentModal');
        if (!modalEl || typeof bootstrap === 'undefined' || !bootstrap.Modal) return;

        const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        modalInstance.show();
      });
    </script>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>

