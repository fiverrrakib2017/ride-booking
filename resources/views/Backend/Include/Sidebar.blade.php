<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
        <img src="{{ asset('Backend/images/it-fast.png') }}" alt="Logo" class="brand-image elevation-3">
        <span class="brand-text font-weight-light">Ride Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent nav-legacy" data-widget="treeview" role="menu" data-accordion="false">

                <!-- Overview -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ ($route ?? '') == 'admin.dashboard' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Dispatch & Operations -->
                <li class="nav-item">
                    <a href="{{ route('admin.rides.index') }}" class="nav-link sidebar-tab" data-target="tab-rides">
                        <i class="nav-icon fas fa-route"></i>
                        <p>Ride Management</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.vehicles.index') }}" class="nav-link sidebar-tab {{ ($route ?? '') == 'admin.vehicles.index' ? 'active' : '' }}" data-target="tab-vehicles">
                        <i class="nav-icon fas fa-car-side"></i>
                        <p>Vehicles & Fare Rates</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.locations.index') }}" class="nav-link sidebar-tab {{ ($route ?? '') == 'admin.locations.index' ? 'active' : '' }}" data-target="tab-locations">
                        <i class="nav-icon fas fa-map-marker-alt"></i>
                        <p>Locations & Zones</p>
                    </a>
                </li>

                <!-- Accounts & Monitoring -->
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link sidebar-tab {{ ($route ?? '') == 'admin.users.index' ? 'active' : '' }}" data-target="tab-users">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Users & Drivers</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link sidebar-tab" data-target="tab-logs">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Audit Logs</p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
