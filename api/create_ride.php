<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/fare_calculator.php';

$input = json_decode(file_get_contents('php://input') ?: '{}', true) ?: $_POST;

$vehicleId      = (int) ($input['vehicle_type_id'] ?? 0);
$pickupAddress  = trim((string) ($input['pickup_address'] ?? ''));
$dropoffAddress = trim((string) ($input['dropoff_address'] ?? ''));
$pickupLat      = (float) ($input['pickup_lat'] ?? 0.0);
$pickupLng      = (float) ($input['pickup_lng'] ?? 0.0);
$dropoffLat     = (float) ($input['dropoff_lat'] ?? 0.0);
$dropoffLng     = (float) ($input['dropoff_lng'] ?? 0.0);
$paymentMethod  = (string) ($input['payment_method'] ?? 'cash');
$requestKey     = trim((string) ($input['client_request_key'] ?? ''));

if ($vehicleId <= 0 || $pickupAddress === '' || $dropoffAddress === '' || $requestKey === '') {
    json_response(['ok' => false, 'message' => 'প্রয়োজনীয় তথ্য অসম্পূর্ণ'], 422);
}

$allowedPayments = ['cash', 'bkash', 'nagad', 'piprapay'];
if (!in_array($paymentMethod, $allowedPayments, true)) {
    $paymentMethod = 'cash';
}

$existingStmt = $pdo->prepare('SELECT id, ride_code, status, estimated_fare FROM rides WHERE client_request_key = :k LIMIT 1');
$existingStmt->execute(['k' => $requestKey]);
if ($existing = $existingStmt->fetch()) {
    json_response(['ok' => true, 'duplicate' => true, 'ride' => $existing]);
}

$vStmt = $pdo->prepare('SELECT * FROM vehicle_types WHERE id = :id AND is_active = 1 LIMIT 1');
$vStmt->execute(['id' => $vehicleId]);
$vehicle = $vStmt->fetch();
if (!$vehicle) {
    json_response(['ok' => false, 'message' => 'বাহন পাওয়া যায়নি'], 404);
}

$distanceKm  = haversine_km($pickupLat, $pickupLng, $dropoffLat, $dropoffLng);
$durationMin = (int) max(5, round(($distanceKm / 18.0) * 60));
$fare        = calculate_fare($vehicle, $distanceKm, $durationMin);
$rideCode    = 'RD-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$passengerId = 1;

try {
    $pdo->beginTransaction();

    $rideId = (int) db_insert($pdo, 'rides', [
        'ride_code'          => $rideCode,
        'client_request_key' => $requestKey,
        'passenger_id'       => $passengerId,
        'driver_id'          => null,
        'vehicle_type_id'    => $vehicleId,
        'pickup_address'     => $pickupAddress,
        'pickup_lat'         => $pickupLat,
        'pickup_lng'         => $pickupLng,
        'dropoff_address'    => $dropoffAddress,
        'dropoff_lat'        => $dropoffLat,
        'dropoff_lng'        => $dropoffLng,
        'distance_km'        => $fare['distance_km'],
        'duration_min'       => $fare['duration_min'],
        'base_fare'          => $fare['base_fare'],
        'distance_fare'      => $fare['distance_fare'],
        'time_fare'          => $fare['time_fare'],
        'estimated_fare'     => $fare['estimated_fare'],
        'payment_method'     => $paymentMethod,
        'payment_status'     => 'unpaid',
        'status'             => 'searching',
    ]);

    db_insert($pdo, 'ride_status_logs', [
        'ride_id'     => $rideId,
        'from_status' => 'quoted',
        'to_status'   => 'searching',
        'changed_by'  => $passengerId,
        'note'        => 'রাইড বুক করা হয়েছে',
    ]);

    $pdo->commit();
    write_log("Created ride {$rideCode} (id={$rideId}, fare={$fare['estimated_fare']})");

    json_response([
        'ok'   => true,
        'ride' => [
            'id'             => $rideId,
            'ride_code'      => $rideCode,
            'status'         => 'searching',
            'estimated_fare' => $fare['estimated_fare'],
            'vehicle_name'   => $vehicle['name_bn'],
        ],
    ], 201);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    write_log("Create ride error: " . $e->getMessage());
    json_response(['ok' => false, 'message' => 'রাইড সংরক্ষণ করা যায়নি'], 500);
}
