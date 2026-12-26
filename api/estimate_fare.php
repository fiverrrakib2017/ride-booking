<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/fare_calculator.php';

$input = json_decode(file_get_contents('php://input') ?: '{}', true) ?: $_POST;

$pickupLat  = isset($input['pickup_lat']) ? (float) $input['pickup_lat'] : 0.0;
$pickupLng  = isset($input['pickup_lng']) ? (float) $input['pickup_lng'] : 0.0;
$dropoffLat = isset($input['dropoff_lat']) ? (float) $input['dropoff_lat'] : 0.0;
$dropoffLng = isset($input['dropoff_lng']) ? (float) $input['dropoff_lng'] : 0.0;

if ($pickupLat === 0.0 || $dropoffLat === 0.0) {
    json_response(['ok' => false, 'message' => 'সঠিক পিকআপ ও ড্রপ-অফ কো-অর্ডিনেট দিন'], 422);
}

$distanceKm  = haversine_km($pickupLat, $pickupLng, $dropoffLat, $dropoffLng);
$durationMin = (int) max(5, round(($distanceKm / 18.0) * 60));

$vehicles = $pdo->query('SELECT * FROM vehicle_types WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
$quotes = [];

foreach ($vehicles as $v) {
    $fare = calculate_fare($v, $distanceKm, $durationMin);
    $quotes[] = [
        'id'             => (int) $v['id'],
        'code'           => $v['code'],
        'name_bn'        => $v['name_bn'],
        'eta_min'        => (int) $v['eta_min'],
        'seats'          => (int) $v['seats'],
        'distance_km'    => $fare['distance_km'],
        'duration_min'   => $fare['duration_min'],
        'base_fare'      => $fare['base_fare'],
        'distance_fare'  => $fare['distance_fare'],
        'time_fare'      => $fare['time_fare'],
        'estimated_fare' => $fare['estimated_fare'],
    ];
}

json_response([
    'ok'           => true,
    'distance_km'  => $distanceKm,
    'duration_min' => $durationMin,
    'vehicles'     => $quotes,
]);
