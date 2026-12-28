<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <link rel="stylesheet" href="{{ asset('Backend/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Backend/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Backend/dist/css/adminlte.min.css') }}">
    <style>
        body {
            background: #f4f7fb;
        }

        .content-wrapper {
            background: #f4f7fb;
        }

        .student-navbar {
            background: linear-gradient(90deg, #ffffff 0%, #f9fbff 100%);
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            border-bottom: 1px solid rgba(0,0,0,.04);
        }

        .student-user-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px !important;
            border-radius: 50px;
            transition: .2s ease-in-out;
        }

        .student-user-btn:hover {
            background: rgba(0,0,0,.04);
        }

        .student-avatar {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #e9ecef;
        }

        .student-dropdown {
            min-width: 240px;
            border: none;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,.12);
            padding: 10px 0;
        }

        .student-dropdown .dropdown-item {
            padding: 10px 16px;
            font-size: 14px;
        }

        .student-dropdown .dropdown-item:hover {
            background: #f8f9fa;
        }

        .student-badge {
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 999px;
            background: #e8f5e9;
            color: #2e7d32;
            font-weight: 600;
            margin-left: 6px;
        }

        .welcome-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: linear-gradient(135deg, #2f80ed 0%, #56ccf2 100%);
            color: #fff;
            box-shadow: 0 10px 30px rgba(47,128,237,.22);
        }

        .soft-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,.06);
        }

        .info-box {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,.06);
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1f2d3d;
            margin-bottom: 14px;
        }

        .mini-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .timeline > div > .timeline-item {
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
            flex-shrink: 0;
        }

        .table thead th {
            border-top: none;
            background: #f8fbff;
        }

        .sidebar-dark-primary {
            background: linear-gradient(180deg, #1f2d3d 0%, #111827 100%);
        }

        .brand-link {
            border-bottom: 1px solid rgba(255,255,255,.08) !important;
        }

        .nav-sidebar .nav-link {
            border-radius: 10px;
            margin-bottom: 4px;
        }

        .small-text {
            font-size: 13px;
            color: #6c757d;
        }
        .brand-link {
            padding: 12px 10px !important;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand-text {
            font-size: 15px;
            letter-spacing: .4px;
            color: #fff;
        }

        .sidebar-dark-primary .brand-link {
            background: rgba(255,255,255,.02);
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-light student-navbar">
        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link font-weight-bold">Student Panel</span>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item dropdown">
                <a class="nav-link student-user-btn" data-toggle="dropdown" href="#" aria-expanded="false">
                    <img src="{{ asset('Backend/images/avatar.png') }}" alt="Profile" class="student-avatar">
                    <div class="d-none d-md-block text-left">
                        <div class="font-weight-bold" style="line-height:1.1;">
                            {{ auth('student')->user()->username ?? 'Student' }}
                            <span class="student-badge">Student</span>
                        </div>
                        <div class="small" style="color:#6c757d;">View account</div>
                    </div>
                    <i class="fas fa-chevron-down ml-1" style="font-size:12px;"></i>
                </a>

                <div class="dropdown-menu dropdown-menu-right student-dropdown">
                    <div class="dropdown-item-text px-3 pb-2">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('Backend/images/avatar.png') }}" alt="Profile" class="student-avatar mr-3" style="width:44px;height:44px;">
                            <div>
                                <div class="font-weight-bold">{{ auth('student')->user()->username ?? 'Student' }}</div>
                                <div class="small text-muted">Student Account</div>
                            </div>
                        </div>
                    </div>

                    <div class="dropdown-divider"></div>

                    <a href="#" class="dropdown-item">
                        <i class="fas fa-user mr-2 text-primary"></i> Profile
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-calendar-alt mr-2 text-info"></i> Routine
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-file-alt mr-2 text-success"></i> Results
                    </a>

                    <div class="dropdown-divider"></div>

                    <a href="{{ route('student.logout') }}" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex align-items-center justify-content-center">

            <img src="{{ asset('Backend/images/it-fast.png') }}"
                alt="Logo"
                class="brand-image elevation-3"
                >

            <span class="brand-text font-weight-bold ml-2">

            </span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="{{ asset('Backend/images/avatar.png') }}" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block">{{ auth('student')->user()->username ?? 'Student' }}</a>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="#" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>My Profile</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Class Routine</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-book"></i>
                            <p>Subjects</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-clipboard-check"></i>
                            <p>Attendance</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>Results</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-money-check-alt"></i>
                            <p>Fees</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-bell"></i>
                            <p>Notices</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1 class="m-0" style="font-size:26px;font-weight:700;color:#1f2d3d;">Welcome back, {{ auth('student')->user()->username ?? 'Student' }}</h1>
                        <p class="small-text mb-0">Here is your academic overview for today.</p>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <span class="badge badge-primary p-2">Session 2025</span>
                        <span class="badge badge-success p-2">Active Student</span>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <!-- Welcome card -->
                <div class="card welcome-card mb-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="font-weight-bold mb-2">Good to see you today!</h3>
                                <p class="mb-3" style="max-width:650px;">
                                    This dashboard shows your attendance, class routine, results, fees, notices and upcoming school activities.
                                </p>
                                <a href="#" class="btn btn-light btn-sm mr-2">
                                    <i class="fas fa-user mr-1"></i> View Profile
                                </a>
                                <a href="#" class="btn btn-outline-light btn-sm">
                                    <i class="fas fa-file-alt mr-1"></i> Check Results
                                </a>
                            </div>
                            <div class="col-md-4 text-center mt-4 mt-md-0">
                                <img src="{{ asset('Backend/images/avatar.png') }}" alt="Student" style="width:120px;height:120px;border-radius:50%;border:4px solid rgba(255,255,255,.5);background:#fff;padding:4px;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stat cards -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>92%</h3>
                                <p>Attendance</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>8</h3>
                                <p>Subjects</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner text-dark">
                                <h3>৳ 1,200</h3>
                                <p>Fees Due</p>
                            </div>
                            <div class="icon text-dark">
                                <i class="fas fa-money-check-alt"></i>
                            </div>
                            <a href="#" class="small-box-footer text-dark">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>4</h3>
                                <p>New Notices</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-bell"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Left column -->
                    <div class="col-lg-8">

                        <!-- Attendance + Progress -->
                        <div class="card soft-card mb-4">
                            <div class="card-header bg-white border-0">
                                <div class="section-title mb-0">Attendance Overview</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="progress-group mb-4">
                                            Present Days
                                            <span class="float-right"><b>46</b>/50</span>
                                            <div class="progress progress-sm">
                                                <div class="progress-bar bg-success" style="width: 92%"></div>
                                            </div>
                                        </div>

                                        <div class="progress-group mb-4">
                                            Late Days
                                            <span class="float-right"><b>2</b>/50</span>
                                            <div class="progress progress-sm">
                                                <div class="progress-bar bg-warning" style="width: 4%"></div>
                                            </div>
                                        </div>

                                        <div class="progress-group">
                                            Absent Days
                                            <span class="float-right"><b>2</b>/50</span>
                                            <div class="progress progress-sm">
                                                <div class="progress-bar bg-danger" style="width: 4%"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="alert alert-primary mb-3">
                                            <strong>Class:</strong> 10 <br>
                                            <strong>Section:</strong> A <br>
                                            <strong>Roll:</strong> 18
                                        </div>
                                        <div class="alert alert-light border mb-0">
                                            <strong>Next Exam:</strong> Mid Term Examination<br>
                                            <strong>Date:</strong> 12 June 2026
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Routine -->
                        <div class="card soft-card mb-4">
                            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                                <div class="section-title mb-0">Today's Class Routine</div>
                                <span class="badge badge-info">Monday</span>
                            </div>
                            <div class="card-body p-0">
                                <table class="table mb-0 table-hover">
                                    <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Subject</th>
                                        <th>Teacher</th>
                                        <th>Room</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>08:30 - 09:20</td>
                                        <td>Mathematics</td>
                                        <td>Mr. Rahman</td>
                                        <td>Room 101</td>
                                    </tr>
                                    <tr>
                                        <td>09:25 - 10:15</td>
                                        <td>English</td>
                                        <td>Ms. Sultana</td>
                                        <td>Room 102</td>
                                    </tr>
                                    <tr>
                                        <td>10:20 - 11:10</td>
                                        <td>Science</td>
                                        <td>Mr. Hasan</td>
                                        <td>Lab 1</td>
                                    </tr>
                                    <tr>
                                        <td>11:15 - 12:05</td>
                                        <td>Bangla</td>
                                        <td>Ms. Akter</td>
                                        <td>Room 103</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Results -->
                        <div class="card soft-card mb-4">
                            <div class="card-header bg-white border-0">
                                <div class="section-title mb-0">Recent Results</div>
                            </div>
                            <div class="card-body p-0">
                                <table class="table mb-0 table-bordered">
                                    <thead>
                                    <tr>
                                        <th>Exam</th>
                                        <th>Subject</th>
                                        <th>Marks</th>
                                        <th>Grade</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>First Term</td>
                                        <td>Mathematics</td>
                                        <td>88</td>
                                        <td><span class="badge badge-success">A+</span></td>
                                    </tr>
                                    <tr>
                                        <td>First Term</td>
                                        <td>English</td>
                                        <td>79</td>
                                        <td><span class="badge badge-primary">A</span></td>
                                    </tr>
                                    <tr>
                                        <td>First Term</td>
                                        <td>Science</td>
                                        <td>91</td>
                                        <td><span class="badge badge-success">A+</span></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Right column -->
                    <div class="col-lg-4">

                        <!-- Profile summary -->
                        <div class="card soft-card mb-4">
                            <div class="card-body text-center">
                                <img src="{{ asset('Backend/images/avatar.png') }}" class="img-circle elevation-2 mb-3" alt="Profile" style="width:90px;height:90px;">
                                <h5 class="mb-1">{{ auth('student')->user()->username ?? 'Student' }}</h5>
                                <p class="text-muted mb-2">Class 10, Section A</p>
                                <div class="d-flex justify-content-center flex-wrap">
                                    <span class="badge badge-light border mr-1 mb-1 p-2">ID: 2026-011</span>
                                    <span class="badge badge-light border mr-1 mb-1 p-2">Group: Science</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notices -->
                        <div class="card soft-card mb-4">
                            <div class="card-header bg-white border-0">
                                <div class="section-title mb-0">Latest Notices</div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3 pb-2 border-bottom">
                                    <div class="font-weight-bold">Annual Exam Schedule</div>
                                    <div class="small text-muted">Posted 2 days ago</div>
                                </div>
                                <div class="mb-3 pb-2 border-bottom">
                                    <div class="font-weight-bold">School will remain closed</div>
                                    <div class="small text-muted">Posted yesterday</div>
                                </div>
                                <div>
                                    <div class="font-weight-bold">PTA Meeting Notice</div>
                                    <div class="small text-muted">Posted today</div>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming events -->
                        <div class="card soft-card mb-4">
                            <div class="card-header bg-white border-0">
                                <div class="section-title mb-0">Upcoming Events</div>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    <div>
                                        <i class="fas fa-birthday-cake bg-primary"></i>
                                        <div class="timeline-item">
                                            <h3 class="timeline-header">Sports Day</h3>
                                            <div class="timeline-body">
                                                18 June 2026
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <i class="fas fa-flag-checkered bg-success"></i>
                                        <div class="timeline-item">
                                            <h3 class="timeline-header">Mid Term Exam</h3>
                                            <div class="timeline-body">
                                                12 June 2026
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <i class="fas fa-users bg-warning"></i>
                                        <div class="timeline-item">
                                            <h3 class="timeline-header">Parents Meeting</h3>
                                            <div class="timeline-body">
                                                25 June 2026
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick actions -->
                        <div class="card soft-card">
                            <div class="card-header bg-white border-0">
                                <div class="section-title mb-0">Quick Actions</div>
                            </div>
                            <div class="card-body">
                                <a href="#" class="btn btn-outline-primary btn-block mb-2">
                                    <i class="fas fa-user mr-1"></i> View Profile
                                </a>
                                <a href="#" class="btn btn-outline-success btn-block mb-2">
                                    <i class="fas fa-file-alt mr-1"></i> Check Results
                                </a>
                                <a href="#" class="btn btn-outline-info btn-block">
                                    <i class="fas fa-calendar-alt mr-1"></i> View Routine
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>Copyright &copy; {{ date('Y') }} IT-FAST</strong>
        <div class="float-right d-none d-sm-inline-block">
            <b>Develop by: Rakib Mahmud</b>
        </div>
    </footer>
</div>

<script src="{{ asset('Backend/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('Backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('Backend/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
