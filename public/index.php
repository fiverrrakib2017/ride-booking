<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

$locations = $pdo->query('SELECT * FROM locations ORDER BY id ASC')->fetchAll();
$rides = $pdo->query('
    SELECT r.*, v.name_bn AS vehicle_name
    FROM rides r
    JOIN vehicle_types v ON v.id = r.vehicle_type_id
    ORDER BY r.id DESC
    LIMIT 15
')->fetchAll();
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>রাইড বুকিং ও ভাড়া ক্যালকুলেটর (ম্যাপ সিলেকশনসহ)</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        body { font-family: 'Hind Siliguri', sans-serif; background-color: #f4f6f9; }
        .dotted-box { border: 1.5px dashed #adb5bd; border-radius: 8px; background: #fff; }
        .vehicle-card { border: 1.5px dashed #ced4da; border-radius: 8px; cursor: pointer; transition: .2s; }
        .vehicle-card.active, .vehicle-card:hover { border-color: #dc3545; background: #fff5f5; }
        #rideMap {
            height: 360px;
            width: 100%;
            border-radius: 8px;
            border: 1.5px dashed #adb5bd;
            z-index: 1;
        }
        .map-mode-group .btn.active {
            box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.25);
        }
        .coord-text { font-size: 11px; color: #6c757d; }
    </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white border-bottom">
        <div class="container">
            <span class="navbar-brand font-weight-bold text-danger">
                <i class="fas fa-motorcycle mr-1"></i> পাঠাও রাইড
            </span>
        </div>
    </nav>

    <div class="content-wrapper py-4">
        <div class="container">
            <div class="row">
                <!-- বাম পাশ -->
                <div class="col-lg-5 mb-4">
                    <div class="card card-outline card-danger shadow-sm">
                        <div class="card-header bg-white">
                            <h3 class="card-title font-weight-bold"><i class="fas fa-route text-danger mr-1"></i> কোথায় যাবেন?</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="text-sm text-muted mb-1">পিকআপ লোকেশন (ড্রপডাউন বা ম্যাপ থেকে)</label>
                                <select id="pickupSelect" class="form-control mb-1">
                                    <?php foreach ($locations as $loc): ?>
                                        <option value="<?= (int)$loc['id'] ?>"
                                            data-lat="<?= $loc['lat'] ?>"
                                            data-lng="<?= $loc['lng'] ?>"
                                            data-label="<?= htmlspecialchars($loc['label_bn'], ENT_QUOTES) ?>">
                                            <?= htmlspecialchars($loc['label_bn']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="custom" data-lat="" data-lng="" data-label="">ম্যাপ থেকে কাস্টম পিকআপ</option>
                                </select>
                                <input type="text" id="pickupAddress" class="form-control form-control-sm" placeholder="পিকআপ ঠিকানা">
                                <div class="coord-text mt-1" id="pickupCoordText"></div>
                            </div>

                            <div class="form-group">
                                <label class="text-sm text-muted mb-1">ড্রপ-অফ লোকেশন (ড্রপডাউন বা ম্যাপ থেকে)</label>
                                <select id="dropoffSelect" class="form-control mb-1">
                                    <?php foreach ($locations as $i => $loc): ?>
                                        <option value="<?= (int)$loc['id'] ?>" <?= $i === 1 ? 'selected' : '' ?>
                                            data-lat="<?= $loc['lat'] ?>"
                                            data-lng="<?= $loc['lng'] ?>"
                                            data-label="<?= htmlspecialchars($loc['label_bn'], ENT_QUOTES) ?>">
                                            <?= htmlspecialchars($loc['label_bn']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="custom" data-lat="" data-lng="" data-label="">ম্যাপ থেকে কাস্টম ড্রপ-অফ</option>
                                </select>
                                <input type="text" id="dropoffAddress" class="form-control form-control-sm" placeholder="ড্রপ-অফ ঠিকানা">
                                <div class="coord-text mt-1" id="dropoffCoordText"></div>
                            </div>

                            <label class="font-weight-bold text-sm mb-2">বাহন নির্বাচন করুন</label>
                            <div id="vehicleList" class="mb-3"></div>

                            <div class="form-group">
                                <label class="text-sm text-muted">পেমেন্ট মাধ্যম</label>
                                <select id="paymentMethod" class="form-control">
                                    <option value="cash">ক্যাশ</option>
                                    <option value="bkash">bKash</option>
                                    <option value="nagad">Nagad</option>
                                    <option value="piprapay">PipraPay</option>
                                </select>
                            </div>

                            <button id="btnConfirmRide" class="btn btn-danger btn-block btn-lg font-weight-bold">
                                <i class="fas fa-check-circle mr-1"></i> রাইড কনফার্ম করুন
                            </button>
                            <div id="bookingAlert" class="mt-3"></div>
                        </div>
                    </div>
                </div>

                <!-- ডান পাশ -->
                <div class="col-lg-7">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold mb-1 mb-md-0">
                                <i class="fas fa-map-marked-alt text-primary mr-1"></i> ম্যাপে ক্লিক করে পিন সিলেক্ট করুন
                            </h3>
                            <span id="distanceBadge" class="badge badge-danger px-2 py-1">দূরত্ব: -- কি.মি.</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                <div class="btn-group btn-group-sm map-mode-group" role="group">
                                    <button type="button" class="btn btn-success active" id="modePickup">
                                        <i class="fas fa-dot-circle mr-1"></i> পিকআপ সিলেক্ট করুন
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" id="modeDropoff">
                                        <i class="fas fa-map-marker-alt mr-1"></i> ড্রপ-অফ সিলেক্ট করুন
                                    </button>
                                </div>
                                <small class="text-muted mt-1 mt-md-0">পিন টেনে (drag) নিখুঁত লোকেশন ঠিক করা যাবে</small>
                            </div>

                            <div id="rideMap" class="mb-3"></div>

                            <div class="dotted-box p-3">
                                <h6 class="font-weight-bold border-bottom pb-2 mb-2">
                                    ভাড়ার বিস্তারিত (<span id="fareVehicleName">বাইক</span>)
                                </h6>
                                <div class="row text-sm">
                                    <div class="col-6 text-muted">বেস ভাড়া</div>
                                    <div class="col-6 text-right font-weight-bold" id="fareBase">৳ 0</div>
                                    <div class="col-6 text-muted">দূরত্বের ভাড়া</div>
                                    <div class="col-6 text-right font-weight-bold" id="fareDistance">৳ 0</div>
                                    <div class="col-6 text-muted">সময়ের ভাড়া</div>
                                    <div class="col-6 text-right font-weight-bold" id="fareTime">৳ 0</div>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-bold">সর্বমোট আনুমানিক ভাড়া</span>
                                    <span class="h4 font-weight-bold text-danger mb-0" id="fareTotal">৳ 0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h3 class="card-title font-weight-bold">সাম্প্রতিক রাইডসমূহ</h3>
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
                                        <th>অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody id="ridesTbody">
                                    <?php foreach ($rides as $r): ?>
                                        <tr data-id="<?= (int)$r['id'] ?>">
                                            <td><?= htmlspecialchars($r['ride_code']) ?></td>
                                            <td><?= htmlspecialchars($r['pickup_address']) ?> → <?= htmlspecialchars($r['dropoff_address']) ?></td>
                                            <td><?= htmlspecialchars($r['vehicle_name']) ?></td>
                                            <td>৳ <?= number_format((float)$r['estimated_fare'], 2) ?></td>
                                            <td><span class="badge badge-info ride-status"><?= htmlspecialchars($r['status']) ?></span></td>
                                            <td>
                                                <?php if ($r['status'] === 'searching'): ?>
                                                    <button class="btn btn-xs btn-success btn-action" data-action="accept">Accept</button>
                                                    <button class="btn btn-xs btn-outline-danger btn-action" data-action="cancel">Cancel</button>
                                                <?php elseif ($r['status'] === 'accepted'): ?>
                                                    <button class="btn btn-xs btn-primary btn-action" data-action="start">Start</button>
                                                <?php elseif ($r['status'] === 'ongoing'): ?>
                                                    <button class="btn btn-xs btn-dark btn-action" data-action="complete">Complete</button>
                                                <?php endif; ?>
                                            </td>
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
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
$(function () {
    let quotes = [];
    let selectedVehicleId = null;
    let requestKey = 'req_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    let pickMode = 'pickup'; // 'pickup' or 'dropoff'

    const firstOpt = $('#pickupSelect option:selected');
    const secondOpt = $('#dropoffSelect option:selected');

    let pickupPos = {
        lat: Number(firstOpt.data('lat')) || 23.7764,
        lng: Number(firstOpt.data('lng')) || 90.4258,
        label: firstOpt.data('label') || 'বাড্ডা লিংক রোড, ঢাকা'
    };
    let dropoffPos = {
        lat: Number(secondOpt.data('lat')) || 23.7949,
        lng: Number(secondOpt.data('lng')) || 90.4143,
        label: secondOpt.data('label') || 'গুলশান ২, ঢাকা'
    };

    // Leaflet ম্যাপ সেটআপ (OpenStreetMap)
    const map = L.map('rideMap').setView([pickupPos.lat, pickupPos.lng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const pickupIcon = L.divIcon({
        className: 'custom-pickup-pin',
        html: '<div style="background:#28a745;color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.35);"><i class="fas fa-dot-circle"></i></div>',
        iconSize: [28, 28],
        iconAnchor: [14, 14]
    });

    const dropoffIcon = L.divIcon({
        className: 'custom-dropoff-pin',
        html: '<div style="background:#dc3545;color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.35);"><i class="fas fa-map-marker-alt"></i></div>',
        iconSize: [28, 28],
        iconAnchor: [14, 28]
    });

    const pickupMarker = L.marker([pickupPos.lat, pickupPos.lng], { draggable: true, icon: pickupIcon }).addTo(map).bindPopup('পিকআপ');
    const dropoffMarker = L.marker([dropoffPos.lat, dropoffPos.lng], { draggable: true, icon: dropoffIcon }).addTo(map).bindPopup('ড্রপ-অফ');
    let routeLine = L.polyline([[pickupPos.lat, pickupPos.lng], [dropoffPos.lat, dropoffPos.lng]], {
        color: '#dc3545', weight: 4, dashArray: '8, 8'
    }).addTo(map);

    function syncUIAndRoute(fitBounds = false) {
        $('#pickupAddress').val(pickupPos.label);
        $('#dropoffAddress').val(dropoffPos.label);
        $('#pickupCoordText').text(`Lat: ${pickupPos.lat.toFixed(5)}, Lng: ${pickupPos.lng.toFixed(5)}`);
        $('#dropoffCoordText').text(`Lat: ${dropoffPos.lat.toFixed(5)}, Lng: ${dropoffPos.lng.toFixed(5)}`);

        pickupMarker.setLatLng([pickupPos.lat, pickupPos.lng]);
        dropoffMarker.setLatLng([dropoffPos.lat, dropoffPos.lng]);
        routeLine.setLatLngs([[pickupPos.lat, pickupPos.lng], [dropoffPos.lat, dropoffPos.lng]]);

        if (fitBounds) {
            const bounds = L.latLngBounds([[pickupPos.lat, pickupPos.lng], [dropoffPos.lat, dropoffPos.lng]]);
            map.fitBounds(bounds, { padding: [45, 45] });
        }
    }

    // ম্যাপে ক্লিক করলে সিলেক্ট করা মোড অনুযায়ী পিন বসবে
    map.on('click', function (e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        if (pickMode === 'pickup') {
            pickupPos = { lat, lng, label: `পিকআপ (${lat.toFixed(4)}, ${lng.toFixed(4)})` };
            $('#pickupSelect').val('custom');
            // পিকআপ সেট করার পর স্বয়ংক্রিয়ভাবে ড্রপ-অফ মোডে সুইচ
            setPickMode('dropoff');
        } else {
            dropoffPos = { lat, lng, label: `ড্রপ-অফ (${lat.toFixed(4)}, ${lng.toFixed(4)})` };
            $('#dropoffSelect').val('custom');
        }
        syncUIAndRoute(false);
        fetchEstimate();
    });

    // মার্কার ড্র্যাগ করলে ভাড়া আপডেট
    pickupMarker.on('dragend', function () {
        const pos = pickupMarker.getLatLng();
        pickupPos = { lat: pos.lat, lng: pos.lng, label: `পিকআপ (${pos.lat.toFixed(4)}, ${pos.lng.toFixed(4)})` };
        $('#pickupSelect').val('custom');
        syncUIAndRoute(false);
        fetchEstimate();
    });

    dropoffMarker.on('dragend', function () {
        const pos = dropoffMarker.getLatLng();
        dropoffPos = { lat: pos.lat, lng: pos.lng, label: `ড্রপ-অফ (${pos.lat.toFixed(4)}, ${pos.lng.toFixed(4)})` };
        $('#dropoffSelect').val('custom');
        syncUIAndRoute(false);
        fetchEstimate();
    });

    function setPickMode(mode) {
        pickMode = mode;
        if (mode === 'pickup') {
            $('#modePickup').addClass('btn-success active').removeClass('btn-outline-success');
            $('#modeDropoff').addClass('btn-outline-danger').removeClass('btn-danger active');
        } else {
            $('#modeDropoff').addClass('btn-danger active').removeClass('btn-outline-danger');
            $('#modePickup').addClass('btn-outline-success').removeClass('btn-success active');
        }
    }

    $('#modePickup').on('click', () => setPickMode('pickup'));
    $('#modeDropoff').on('click', () => setPickMode('dropoff'));

    function renderFareBreakdown(q) {
        if (!q) return;
        $('#fareVehicleName').text(q.name_bn);
        $('#fareBase').text('৳ ' + Number(q.base_fare).toFixed(2));
        $('#fareDistance').text('৳ ' + Number(q.distance_fare).toFixed(2));
        $('#fareTime').text('৳ ' + Number(q.time_fare).toFixed(2));
        $('#fareTotal').text('৳ ' + Number(q.estimated_fare).toFixed(2));
        $('#distanceBadge').text('দূরত্ব: ' + Number(q.distance_km).toFixed(2) + ' কি.মি. (' + q.duration_min + ' মি.)');
    }

    function renderVehicles() {
        const iconMap = { bike: 'fa-motorcycle', car_ac: 'fa-car', cng: 'fa-shuttle-van' };
        let html = '';
        quotes.forEach((q) => {
            const active = q.id === selectedVehicleId ? 'active' : '';
            const icon = iconMap[q.code] || 'fa-car-side';
            html += `
                <div class="vehicle-card ${active} p-3 mb-2 d-flex justify-content-between align-items-center" data-id="${q.id}">
                    <div class="d-flex align-items-center">
                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width:40px;height:40px;">
                            <i class="fas ${icon}"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 font-weight-bold">${q.name_bn}</h6>
                            <small class="text-muted">${q.eta_min} মিনিটে পৌঁছাবে • ${q.seats} জন</small>
                        </div>
                    </div>
                    <div class="text-right">
                        <h5 class="mb-0 font-weight-bold text-danger">৳ ${Number(q.estimated_fare).toFixed(0)}</h5>
                        <small class="text-muted">আনুমানিক</small>
                    </div>
                </div>`;
        });
        $('#vehicleList').html(html);
        const current = quotes.find(x => x.id === selectedVehicleId) || quotes[0];
        if (current) {
            selectedVehicleId = current.id;
            renderFareBreakdown(current);
        }
    }

    function fetchEstimate() {
        requestKey = 'req_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
        $.ajax({
            url: '../api/estimate_fare.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                pickup_lat: pickupPos.lat,
                pickup_lng: pickupPos.lng,
                dropoff_lat: dropoffPos.lat,
                dropoff_lng: dropoffPos.lng
            }),
            success: function (res) {
                if (res.ok) {
                    quotes = res.vehicles;
                    if (!quotes.some(v => v.id === selectedVehicleId)) {
                        selectedVehicleId = quotes[0] ? quotes[0].id : null;
                    }
                    renderVehicles();
                }
            }
        });
    }

    $(document).on('click', '.vehicle-card', function () {
        selectedVehicleId = Number($(this).data('id'));
        renderVehicles();
    });

    $('#pickupSelect').on('change', function () {
        const opt = $(this).find('option:selected');
        if (opt.val() === 'custom') return;
        pickupPos = {
            lat: Number(opt.data('lat')),
            lng: Number(opt.data('lng')),
            label: opt.data('label')
        };
        syncUIAndRoute(true);
        fetchEstimate();
    });

    $('#dropoffSelect').on('change', function () {
        const opt = $(this).find('option:selected');
        if (opt.val() === 'custom') return;
        dropoffPos = {
            lat: Number(opt.data('lat')),
            lng: Number(opt.data('lng')),
            label: opt.data('label')
        };
        syncUIAndRoute(true);
        fetchEstimate();
    });

    $('#btnConfirmRide').on('click', function () {
        const btn = $(this).prop('disabled', true);
        $.ajax({
            url: '../api/create_ride.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                vehicle_type_id: selectedVehicleId,
                pickup_address: $('#pickupAddress').val() || pickupPos.label,
                pickup_lat: pickupPos.lat,
                pickup_lng: pickupPos.lng,
                dropoff_address: $('#dropoffAddress').val() || dropoffPos.label,
                dropoff_lat: dropoffPos.lat,
                dropoff_lng: dropoffPos.lng,
                payment_method: $('#paymentMethod').val(),
                client_request_key: requestKey
            }),
            success: function (res) {
                if (res.ok) {
                    $('#bookingAlert').html(`<div class="alert alert-success">রাইড বুক হয়েছে: <strong>${res.ride.ride_code}</strong> (৳ ${res.ride.estimated_fare})</div>`);
                    setTimeout(() => location.reload(), 700);
                } else {
                    $('#bookingAlert').html(`<div class="alert alert-danger">${res.message}</div>`);
                }
            },
            complete: function () { btn.prop('disabled', false); }
        });
    });

    $(document).on('click', '.btn-action', function () {
        const row = $(this).closest('tr');
        const rideId = row.data('id');
        const action = $(this).data('action');

        $.ajax({
            url: '../api/update_status.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ ride_id: rideId, action: action }),
            success: function (res) {
                if (res.ok) {
                    location.reload();
                } else {
                    alert(res.message);
                }
            }
        });
    });

    syncUIAndRoute(true);
    fetchEstimate();
});
</script>
</body>
</html>
