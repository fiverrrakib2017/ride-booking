<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

/*--------------------------------------
  Dashboard Summary Queries
--------------------------------------*/
$stats = $pdo->query("
    SELECT
        COUNT(*) AS total_rides,
        SUM(CASE WHEN status IN ('searching','accepted','ongoing') THEN 1 ELSE 0 END) AS active_rides,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_rides,
        SUM(CASE WHEN status = 'completed' THEN COALESCE(final_fare, estimated_fare) ELSE 0 END) AS total_revenue
    FROM rides
")->fetch();

$totalDrivers = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'driver'")->fetchColumn();
$totalUsers   = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'rider_passenger'")->fetchColumn();

$vehicles  = $pdo->query('SELECT * FROM vehicle_types ORDER BY id ASC')->fetchAll();
$locations = $pdo->query('SELECT * FROM locations ORDER BY id ASC')->fetchAll();
$users     = $pdo->query('SELECT * FROM users ORDER BY id DESC')->fetchAll();
$drivers   = $pdo->query("SELECT id, full_name, phone FROM users WHERE role = 'driver' AND status = 'active' ORDER BY full_name ASC")->fetchAll();

$rides = $pdo->query('
    SELECT r.*,
           v.name_bn AS vehicle_name,
           p.full_name AS passenger_name,
           d.full_name AS driver_name
    FROM rides r
    JOIN vehicle_types v ON v.id = r.vehicle_type_id
    LEFT JOIN users p ON p.id = r.passenger_id
    LEFT JOIN users d ON d.id = r.driver_id
    ORDER BY r.id DESC
    LIMIT 100
')->fetchAll();

$logs = $pdo->query('
    SELECT l.*, r.ride_code
    FROM ride_status_logs l
    LEFT JOIN rides r ON r.id = l.ride_id
    ORDER BY l.id DESC
    LIMIT 40
')->fetchAll();
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অ্যাডমিন প্যানেল - পাঠাও রাইড</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        body { font-family: 'Hind Siliguri', sans-serif; background-color: #f4f6f9; }
        .dotted-card { border: 1.5px dashed #adb5bd; border-radius: 8px; }
        .nav-sidebar .nav-link.active { background-color: #dc3545 !important; color: #fff !important; }
        .small-box { border-radius: 8px; }
        .table td, .table th { vertical-align: middle; }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link font-weight-bold text-dark">রাইড বুকিং কন্ট্রোল প্যানেল</span>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a href="index.php" class="btn btn-sm btn-outline-danger mr-2" target="_blank">
                    <i class="fas fa-external-link-alt mr-1"></i> ইউজার বুকিং পেজ
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Sidebar -->
    <aside class="main-sidebar sidebar-light-danger elevation-2">
        <a href="admin.php" class="brand-link border-bottom">
            <i class="fas fa-motorcycle text-danger ml-3 mr-2"></i>
            <span class="brand-text font-weight-bold text-danger">পাঠাও অ্যাডমিন</span>
        </a>
        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    <li class="nav-item">
                        <a href="#" class="nav-link active sidebar-tab" data-target="tab-dashboard">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>ড্যাশবোর্ড</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link sidebar-tab" data-target="tab-rides">
                            <i class="nav-icon fas fa-route"></i><p>রাইড ম্যানেজমেন্ট</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link sidebar-tab" data-target="tab-vehicles">
                            <i class="nav-icon fas fa-car-side"></i><p>বাহন ও ভাড়া রেট</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link sidebar-tab" data-target="tab-locations">
                            <i class="nav-icon fas fa-map-marker-alt"></i><p>লোকেশনসমূহ</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link sidebar-tab" data-target="tab-users">
                            <i class="nav-icon fas fa-users"></i><p>ইউজার ও ড্রাইভার</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link sidebar-tab" data-target="tab-logs">
                            <i class="nav-icon fas fa-history"></i><p>অডিট লগ</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper p-3">
        <div class="container-fluid">

            <!-- TAB 1: DASHBOARD -->
            <div class="tab-pane active" id="tab-dashboard">
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3><?= (int) ($stats['total_rides'] ?? 0) ?></h3>
                                <p>মোট রাইড</p>
                            </div>
                            <div class="icon"><i class="fas fa-route"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3><?= (int) ($stats['active_rides'] ?? 0) ?></h3>
                                <p>চলমান / সার্চিং রাইড</p>
                            </div>
                            <div class="icon"><i class="fas fa-spinner"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>৳ <?= number_format((float) ($stats['total_revenue'] ?? 0), 2) ?></h3>
                                <p>মোট আয় (সম্পন্ন রাইড)</p>
                            </div>
                            <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?= $totalDrivers ?> / <?= $totalUsers ?></h3>
                                <p>ড্রাইভার / প্যাসেঞ্জার</p>
                            </div>
                            <div class="icon"><i class="fas fa-users"></i></div>
                        </div>
                    </div>
                </div>

                <div class="card card-outline card-danger shadow-sm">
                    <div class="card-header bg-white">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-clock text-danger mr-1"></i> সাম্প্রতিক ৫টি রাইড</h3>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-striped mb-0 text-sm">
                            <thead>
                                <tr>
                                    <th>কোড</th>
                                    <th>রুট</th>
                                    <th>বাহন</th>
                                    <th>ভাড়া</th>
                                    <th>স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($rides, 0, 5) as $r): ?>
                                    <tr>
                                        <td class="font-weight-bold"><?= htmlspecialchars($r['ride_code']) ?></td>
                                        <td><?= htmlspecialchars($r['pickup_address']) ?> → <?= htmlspecialchars($r['dropoff_address']) ?></td>
                                        <td><?= htmlspecialchars($r['vehicle_name']) ?></td>
                                        <td>৳ <?= number_format((float) $r['estimated_fare'], 2) ?></td>
                                        <td><span class="badge badge-info"><?= htmlspecialchars($r['status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 2: RIDES MANAGEMENT -->
            <div class="tab-pane" id="tab-rides">
                <div class="card card-outline card-danger shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-route text-danger mr-1"></i> সকল রাইড কন্ট্রোল</h3>
                        <button class="btn btn-sm btn-outline-secondary" onclick="location.reload()">
                            <i class="fas fa-sync-alt mr-1"></i> রিফ্রেশ
                        </button>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-bordered table-hover mb-0 text-sm">
                            <thead class="bg-light">
                                <tr>
                                    <th>কোড</th>
                                    <th>রুট ও দূরত্ব</th>
                                    <th>বাহন / ভাড়া</th>
                                    <th>ড্রাইভার অ্যাসাইন</th>
                                    <th>স্ট্যাটাস ও পেমেন্ট</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rides as $r): ?>
                                    <tr data-ride-id="<?= (int) $r['id'] ?>">
                                        <td>
                                            <strong><?= htmlspecialchars($r['ride_code']) ?></strong><br>
                                            <small class="text-muted"><?= htmlspecialchars($r['created_at']) ?></small>
                                        </td>
                                        <td>
                                            <div><i class="fas fa-dot-circle text-success"></i> <?= htmlspecialchars($r['pickup_address']) ?></div>
                                            <div><i class="fas fa-map-marker-alt text-danger"></i> <?= htmlspecialchars($r['dropoff_address']) ?></div>
                                            <small class="text-muted"><?= (float) $r['distance_km'] ?> কি.মি. • <?= (int) $r['duration_min'] ?> মি.</small>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($r['vehicle_name']) ?><br>
                                            <strong class="text-danger">৳ <?= number_format((float) $r['estimated_fare'], 2) ?></strong>
                                            <small class="d-block text-muted"><?= htmlspecialchars(strtoupper($r['payment_method'])) ?></small>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <select class="form-control ride-driver-select">
                                                    <option value="">-- ড্রাইভার --</option>
                                                    <?php foreach ($drivers as $d): ?>
                                                        <option value="<?= (int) $d['id'] ?>" <?= ((int) $r['driver_id'] === (int) $d['id']) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($d['full_name']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="input-group-append">
                                                    <button class="btn btn-info btn-assign-driver">Assign</button>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <select class="form-control form-control-sm mb-1 ride-status-select">
                                                <?php foreach (['searching','accepted','ongoing','completed','cancelled'] as $st): ?>
                                                    <option value="<?= $st ?>" <?= $r['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <select class="form-control form-control-sm ride-pay-select">
                                                <?php foreach (['unpaid','paid','refunded'] as $ps): ?>
                                                    <option value="<?= $ps ?>" <?= $r['payment_status'] === $ps ? 'selected' : '' ?>><?= $ps ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-danger btn-save-ride">সেভ করুন</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 3: VEHICLES & FARE RATES -->
            <div class="tab-pane" id="tab-vehicles">
                <div class="card card-outline card-danger shadow-sm mb-3">
                    <div class="card-header bg-white">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-plus-circle text-danger mr-1"></i> নতুন বাহন / ভাড়া রেট যুক্ত করুন</h3>
                    </div>
                    <div class="card-body">
                        <form id="vehicleForm" class="row">
                            <input type="hidden" name="id" id="v_id" value="0">
                            <div class="col-md-2 form-group">
                                <label class="text-sm">কোড (ইংরেজি)</label>
                                <input type="text" class="form-control form-control-sm" id="v_code" placeholder="bike" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">নাম (বাংলা)</label>
                                <input type="text" class="form-control form-control-sm" id="v_name" placeholder="বাইক" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">বেস ভাড়া (৳)</label>
                                <input type="number" step="0.01" class="form-control form-control-sm" id="v_base" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">প্রতি কি.মি. (৳)</label>
                                <input type="number" step="0.01" class="form-control form-control-sm" id="v_km" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">প্রতি মিনিট (৳)</label>
                                <input type="number" step="0.01" class="form-control form-control-sm" id="v_min" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">সর্বনিম্ন ভাড়া (৳)</label>
                                <input type="number" step="0.01" class="form-control form-control-sm" id="v_min_fare" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">ETA (মিনিট)</label>
                                <input type="number" class="form-control form-control-sm" id="v_eta" value="4" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">আসন সংখ্যা</label>
                                <input type="number" class="form-control form-control-sm" id="v_seats" value="1" required>
                            </div>
                            <div class="col-md-4 form-group d-flex align-items-end">
                                <button type="submit" class="btn btn-sm btn-danger mr-2"><i class="fas fa-save mr-1"></i> সেভ করুন</button>
                                <button type="button" class="btn btn-sm btn-secondary" id="v_reset">রিসেট</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-striped mb-0 text-sm">
                            <thead>
                                <tr>
                                    <th>কোড</th>
                                    <th>বাহন</th>
                                    <th>বেস</th>
                                    <th>প্রতি কি.মি.</th>
                                    <th>প্রতি মি.</th>
                                    <th>সর্বনিম্ন</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($vehicles as $v): ?>
                                    <tr>
                                        <td><code><?= htmlspecialchars($v['code']) ?></code></td>
                                        <td class="font-weight-bold"><?= htmlspecialchars($v['name_bn']) ?></td>
                                        <td>৳ <?= number_format((float) $v['base_fare'], 2) ?></td>
                                        <td>৳ <?= number_format((float) $v['per_km_rate'], 2) ?></td>
                                        <td>৳ <?= number_format((float) $v['per_min_rate'], 2) ?></td>
                                        <td>৳ <?= number_format((float) $v['min_fare'], 2) ?></td>
                                        <td>
                                            <span class="badge <?= $v['is_active'] ? 'badge-success' : 'badge-secondary' ?>">
                                                <?= $v['is_active'] ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-xs btn-primary btn-edit-vehicle"
                                                data-json='<?= htmlspecialchars(json_encode($v), ENT_QUOTES) ?>'>Edit</button>
                                            <button class="btn btn-xs btn-warning btn-toggle-vehicle"
                                                data-id="<?= (int) $v['id'] ?>"
                                                data-next="<?= $v['is_active'] ? 0 : 1 ?>">
                                                <?= $v['is_active'] ? 'Disable' : 'Enable' ?>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 4: LOCATIONS -->
            <div class="tab-pane" id="tab-locations">
                <div class="card card-outline card-danger shadow-sm mb-3">
                    <div class="card-header bg-white">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-map-pin text-danger mr-1"></i> নতুন লোকেশন যোগ করুন</h3>
                    </div>
                    <div class="card-body">
                        <form id="locationForm" class="row">
                            <input type="hidden" id="l_id" value="0">
                            <div class="col-md-4 form-group">
                                <label class="text-sm">ঠিকানা (বাংলা)</label>
                                <input type="text" class="form-control form-control-sm" id="l_label" placeholder="বনানী ১১, ঢাকা" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">এরিয়া</label>
                                <input type="text" class="form-control form-control-sm" id="l_area" placeholder="Banani">
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">Latitude</label>
                                <input type="number" step="0.0000001" class="form-control form-control-sm" id="l_lat" placeholder="23.7937" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label class="text-sm">Longitude</label>
                                <input type="number" step="0.0000001" class="form-control form-control-sm" id="l_lng" placeholder="90.4066" required>
                            </div>
                            <div class="col-md-2 form-group d-flex align-items-end">
                                <button type="submit" class="btn btn-sm btn-danger">সেভ</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-striped mb-0 text-sm">
                            <thead>
                                <tr>
                                    <th>ঠিকানা</th>
                                    <th>এরিয়া</th>
                                    <th>Lat / Lng</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($locations as $loc): ?>
                                    <tr>
                                        <td class="font-weight-bold"><?= htmlspecialchars($loc['label_bn']) ?></td>
                                        <td><?= htmlspecialchars((string) $loc['area_name']) ?></td>
                                        <td><code><?= $loc['lat'] ?>, <?= $loc['lng'] ?></code></td>
                                        <td>
                                            <button class="btn btn-xs btn-danger btn-del-location" data-id="<?= (int) $loc['id'] ?>">Delete</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 5: USERS & DRIVERS -->
            <div class="tab-pane" id="tab-users">
                <div class="card card-outline card-danger shadow-sm mb-3">
                    <div class="card-header bg-white">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-user-plus text-danger mr-1"></i> নতুন ড্রাইভার / ইউজার যোগ করুন</h3>
                    </div>
                    <div class="card-body">
                        <form id="userForm" class="row">
                            <div class="col-md-4 form-group">
                                <label class="text-sm">পূর্ণ নাম</label>
                                <input type="text" class="form-control form-control-sm" id="u_name" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="text-sm">ফোন নম্বর</label>
                                <input type="text" class="form-control form-control-sm" id="u_phone" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="text-sm">রোল</label>
                                <select id="u_role" class="form-control form-control-sm">
                                    <option value="driver">Driver (রাইডার)</option>
                                    <option value="rider_passenger">Passenger (যাত্রী)</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="col-md-2 form-group d-flex align-items-end">
                                <button type="submit" class="btn btn-sm btn-danger">যুক্ত করুন</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-striped mb-0 text-sm">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>নাম</th>
                                    <th>ফোন</th>
                                    <th>রোল</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td><?= (int) $u['id'] ?></td>
                                        <td class="font-weight-bold"><?= htmlspecialchars($u['full_name']) ?></td>
                                        <td><?= htmlspecialchars($u['phone']) ?></td>
                                        <td><span class="badge badge-info"><?= htmlspecialchars($u['role']) ?></span></td>
                                        <td>
                                            <span class="badge <?= $u['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>">
                                                <?= htmlspecialchars($u['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-xs btn-warning btn-toggle-user"
                                                data-id="<?= (int) $u['id'] ?>"
                                                data-next="<?= $u['status'] === 'active' ? 'suspended' : 'active' ?>">
                                                <?= $u['status'] === 'active' ? 'Suspend' : 'Activate' ?>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 6: AUDIT LOGS -->
            <div class="tab-pane" id="tab-logs">
                <div class="card card-outline card-secondary shadow-sm">
                    <div class="card-header bg-white">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-history mr-1"></i> রাইড স্ট্যাটাস অডিট লগ</h3>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-striped mb-0 text-sm">
                            <thead>
                                <tr>
                                    <th>সময়</th>
                                    <th>রাইড কোড</th>
                                    <th>পূর্ববর্তী</th>
                                    <th>নতুন স্ট্যাটাস</th>
                                    <th>নোট</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $lg): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($lg['created_at']) ?></td>
                                        <td><?= htmlspecialchars((string) $lg['ride_code']) ?></td>
                                        <td><?= htmlspecialchars((string) $lg['from_status']) ?></td>
                                        <td><span class="badge badge-dark"><?= htmlspecialchars($lg['to_status']) ?></span></td>
                                        <td><?= htmlspecialchars((string) $lg['note']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
$(function () {
    function apiCall(payload, reloadAfter = true) {
        return $.ajax({
            url: '../api/admin_actions.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function (res) {
                if (res.ok) {
                    toastr.success(res.message || 'সফল হয়েছে');
                    if (reloadAfter) setTimeout(() => location.reload(), 600);
                } else {
                    toastr.error(res.message || 'ব্যর্থ হয়েছে');
                }
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'সার্ভার এরর';
                toastr.error(msg);
            }
        });
    }

    // Sidebar Tab Navigation
    $('.sidebar-tab').on('click', function (e) {
        e.preventDefault();
        $('.sidebar-tab').removeClass('active');
        $(this).addClass('active');
        const target = $(this).data('target');
        $('.tab-pane').removeClass('active');
        $('#' + target).addClass('active');
    });

    // Ride Controls
    $(document).on('click', '.btn-assign-driver', function () {
        const tr = $(this).closest('tr');
        apiCall({
            action: 'assign_driver',
            ride_id: tr.data('ride-id'),
            driver_id: tr.find('.ride-driver-select').val()
        });
    });

    $(document).on('click', '.btn-save-ride', function () {
        const tr = $(this).closest('tr');
        apiCall({
            action: 'update_ride_status',
            ride_id: tr.data('ride-id'),
            status: tr.find('.ride-status-select').val(),
            payment_status: tr.find('.ride-pay-select').val()
        });
    });

    // Vehicle Controls
    $('#vehicleForm').on('submit', function (e) {
        e.preventDefault();
        apiCall({
            action: 'save_vehicle',
            id: $('#v_id').val(),
            code: $('#v_code').val(),
            name_bn: $('#v_name').val(),
            base_fare: $('#v_base').val(),
            per_km_rate: $('#v_km').val(),
            per_min_rate: $('#v_min').val(),
            min_fare: $('#v_min_fare').val(),
            eta_min: $('#v_eta').val(),
            seats: $('#v_seats').val()
        });
    });

    $(document).on('click', '.btn-edit-vehicle', function () {
        const v = JSON.parse($(this).attr('data-json'));
        $('#v_id').val(v.id);
        $('#v_code').val(v.code);
        $('#v_name').val(v.name_bn);
        $('#v_base').val(v.base_fare);
        $('#v_km').val(v.per_km_rate);
        $('#v_min').val(v.per_min_rate);
        $('#v_min_fare').val(v.min_fare);
        $('#v_eta').val(v.eta_min);
        $('#v_seats').val(v.seats);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    $('#v_reset').on('click', function () {
        $('#vehicleForm')[0].reset();
        $('#v_id').val(0);
    });

    $(document).on('click', '.btn-toggle-vehicle', function () {
        apiCall({
            action: 'toggle_vehicle',
            id: $(this).data('id'),
            is_active: $(this).data('next')
        });
    });

    // Location Controls
    $('#locationForm').on('submit', function (e) {
        e.preventDefault();
        apiCall({
            action: 'save_location',
            id: $('#l_id').val(),
            label_bn: $('#l_label').val(),
            area_name: $('#l_area').val(),
            lat: $('#l_lat').val(),
            lng: $('#l_lng').val()
        });
    });

    $(document).on('click', '.btn-del-location', function () {
        if (!confirm('লোকেশনটি মুছে ফেলবেন?')) return;
        apiCall({ action: 'delete_location', id: $(this).data('id') });
    });

    // User Controls
    $('#userForm').on('submit', function (e) {
        e.preventDefault();
        apiCall({
            action: 'save_user',
            full_name: $('#u_name').val(),
            phone: $('#u_phone').val(),
            role: $('#u_role').val()
        });
    });

    $(document).on('click', '.btn-toggle-user', function () {
        apiCall({
            action: 'toggle_user_status',
            id: $(this).data('id'),
            status: $(this).data('next')
        });
    });
});
</script>
</body>
</html>
