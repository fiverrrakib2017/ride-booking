 <style>
    .section-divider{
        display:flex; align-items:center; gap:12px; margin:16px 0;
    }
    .section-divider::before,
    .section-divider::after{
        content:""; height:1px; flex:1;
        background:linear-gradient(to right, transparent, rgba(255, 255, 255, 0.25));
    }
    .section-divider::after{
        background:linear-gradient(to left, transparent, rgba(255, 255, 255, 0.25));
    }
    .section-divider span{
        font-weight:700; text-transform:uppercase; letter-spacing:.08em; font-size:.85rem; color:#ffffff;
    }
    body.dark-mode .section-divider::before,
    body.dark-mode .section-divider::after{ background:linear-gradient(to right, transparent, rgba(253, 253, 253, 0.25)); }
    body.dark-mode .section-divider span{ color:#ffffff; }
</style>


<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
        @php
            $user = auth()->guard('admin')->user();

            $data = \App\Models\Website_information::where('pop_id', $user->pop_id)->latest()->first();

            if ($user->pop_id === null) {
                $data = \App\Models\Website_information::whereNull('pop_id')->latest()->first();
            }
        @endphp

        @php
            $logoPath = (!empty($data) && !empty($data->logo)) ? public_path('Backend/uploads/photos/' . $data->logo) : null;
        @endphp

        @if ($logoPath && file_exists($logoPath))
            <img src="{{ asset('Backend/uploads/photos/' . $data->logo) }}" width="200px" alt="Logo" class="brand-image elevation-3">
        @endif

        {{-- @if (!empty($data) && $data->logo)
            <img src="{{ asset('Backend/uploads/photos/' . $data->logo) }}" width="200px" alt="Logo" class="brand-image elevation-3">
        @else
            <img src="{{ asset('Backend/img/default-logo.png') }}" alt="Default Logo" class="brand-image elevation-3">
        @endif --}}




    </a>
    <!-- Sidebar -->
    <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{asset('Backend/images/avatar.png')}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="{{ route('admin.dashboard') }}" class="d-block">{{ $data->name ?? 'Guest' }}</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      @can('customers.search')
        @include('Backend.Include._Search')
      @endcan



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Dashboard -->
                @can('dashboard.view')
                    <li class="nav-item ">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link  {{ $route == 'admin.dashboard' ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>{{ __('menu.dashboard') }}</p>
                        </a>
                    </li>
                @endcan




        <!-----------------Settings--------------------->
        @php
            $active_prefix = [
                'admin.settings.information.index',
                'admin.settings.passowrd.change.index',
                'admin.settings.payment.method.index',
            ];
            $_can_view_setings_menu = auth('admin')->user()->hasAnyPermission([
                'settings.information.view',
                'settings.information.update',
                'settings.password.change.view',
                'settings.password.change.update',
                'settings.payment-method.view',
                'settings.payment-method.store',
            ]);
        @endphp
        @if($_can_view_setings_menu)
            <li class="nav-item">
                <a href="#"
                    class="nav-link  {{ Str::startsWith($currentRoute, $active_prefix) ? 'active' : '' }}">
                    <i class="fa fa-cog mr-2 "></i>
                    <p>&nbsp; Settings <i class="right fas fa-angle-left"></i> </p>
                </a>
                <ul class="nav nav-treeview"
                    style="{{ Str::startsWith($currentRoute, $active_prefix) ? 'display: block;' : 'display: none;' }}">
                        @can('settings.information.view')
                            <li class="nav-item">
                                <a href="{{ route('admin.settings.information.index') }}"
                                class="nav-link {{ $route == 'admin.settings.information.index' ? 'active' : '' }}">
                                    <i class="fas fa-info-circle nav-icon"></i>
                                    <p>Application Information</p>
                                </a>
                            </li>
                        @endcan
                        @can('settings.password.change.view')
                            <li class="nav-item">
                                <a href="{{ route('admin.settings.passowrd.change.index') }}"
                                class="nav-link {{ $route == 'admin.settings.passowrd.change.index' ? 'active' : '' }}">
                                    <i class="fas fa-key nav-icon"></i>
                                    <p>Change Password</p>
                                </a>
                            </li>
                        @endcan


                        @can('settings.payment-method.view')
                            <li class="nav-item">
                                <a href="{{ route('admin.settings.payment.method.index') }}"
                                class="nav-link {{ $route == 'admin.settings.payment.method.index' ? 'active' : '' }}">
                                    <i class="fas fa-credit-card nav-icon"></i>
                                    <p>Payment Method</p>
                                </a>
                            </li>
                        @endcan
                </ul>

            </li>
        @endif
        <!-------------User Management------------------>
        @if (empty($branch_user_id) || $branch_user_id == null || $branch_user_id == 0)
            @php
                $active_prefix = [
                    'admin.user.index',
                    'admin.user.logs.index',
                    'admin.user.store',
                    'admin.user.permission',
                    'admin.user.role.index',
                ];
                $_can_view_user_menu = auth('admin')->user()->hasAnyPermission([
                    'manage.user.list',
                    'manage.user.logs.list',
                    'manage.role.list',
                ]);
            @endphp
            @if ($_can_view_user_menu)
                <li class="nav-item has-treeview ">
                    <a href="#"
                        class="nav-link {{ Str::startsWith($currentRoute, $active_prefix) ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>User Management <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview"
                        style="{{ Str::startsWith($currentRoute, $active_prefix) ? 'display: block;' : 'display: none;' }}">
                            @can('manage.user.list')
                                <li class="nav-item">
                                    <a href="{{ route('admin.user.index') }}"
                                        class="nav-link {{ $route == 'admin.user.index' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Users</p>
                                    </a>
                                </li>
                            @endcan
                            @can('manage.user.logs.list')
                                <li class="nav-item">
                                    <a href="{{ route('admin.user.logs.index') }}"
                                        class="nav-link {{ $route == 'admin.user.logs.index' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Login Activity</p>
                                    </a>
                                </li>
                            @endcan


                            @can('manage.role.list')
                                <li class="nav-item">
                                    <a href="{{ route('admin.user.role.index') }}"
                                        class="nav-link {{ $route == 'admin.user.role.index' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Roles</p>
                                    </a>
                                </li>
                            @endcan

                    </ul>
                </li>
            @endif
        @endif

    </ul>
</nav>
<!-- /.sidebar-menu -->
</div>
<!-- /.sidebar -->
</aside>
