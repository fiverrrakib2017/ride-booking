<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$input  = json_decode(file_get_contents('php://input') ?: '{}', true) ?: $_POST;
$action = trim((string) ($input['action'] ?? ''));

try {
    /*--------------------------------------
      Vehicle Types (Add / Update / Toggle)
    --------------------------------------*/
    if ($action === 'save_vehicle') {
        $id          = (int) ($input['id'] ?? 0);
        $code        = trim((string) ($input['code'] ?? ''));
        $nameBn      = trim((string) ($input['name_bn'] ?? ''));
        $baseFare    = (float) ($input['base_fare'] ?? 0);
        $perKmRate   = (float) ($input['per_km_rate'] ?? 0);
        $perMinRate  = (float) ($input['per_min_rate'] ?? 0);
        $minFare     = (float) ($input['min_fare'] ?? 0);
        $etaMin      = max(1, (int) ($input['eta_min'] ?? 4));
        $seats       = max(1, (int) ($input['seats'] ?? 1));
        $isActive    = isset($input['is_active']) ? ((int) $input['is_active'] ? 1 : 0) : 1;

        if ($code === '' || $nameBn === '') {
            json_response(['ok' => false, 'message' => 'কোড এবং বাহনের নাম আবশ্যক'], 422);
        }

        $data = [
            'code'         => $code,
            'name_bn'      => $nameBn,
            'base_fare'    => $baseFare,
            'per_km_rate'  => $perKmRate,
            'per_min_rate' => $perMinRate,
            'min_fare'     => $minFare,
            'eta_min'      => $etaMin,
            'seats'        => $seats,
            'is_active'    => $isActive,
        ];

        if ($id > 0) {
            db_update($pdo, 'vehicle_types', $data, 'id = :id', ['id' => $id]);
            write_log("Admin updated vehicle_type id={$id}");
            json_response(['ok' => true, 'message' => 'বাহনের তথ্য আপডেট হয়েছে']);
        } else {
            $newId = db_insert($pdo, 'vehicle_types', $data);
            write_log("Admin created vehicle_type id={$newId}");
            json_response(['ok' => true, 'message' => 'নতুন বাহন যুক্ত হয়েছে', 'id' => $newId]);
        }
    }

    if ($action === 'toggle_vehicle') {
        $id = (int) ($input['id'] ?? 0);
        $isActive = (int) ($input['is_active'] ?? 0) ? 1 : 0;
        if ($id <= 0) json_response(['ok' => false, 'message' => 'অবৈধ আইডি'], 422);
        db_update($pdo, 'vehicle_types', ['is_active' => $isActive], 'id = :id', ['id' => $id]);
        json_response(['ok' => true, 'message' => 'স্ট্যাটাস পরিবর্তন হয়েছে']);
    }

    /*--------------------------------------
      Locations (Add / Update / Delete)
    --------------------------------------*/
    if ($action === 'save_location') {
        $id       = (int) ($input['id'] ?? 0);
        $labelBn  = trim((string) ($input['label_bn'] ?? ''));
        $areaName = trim((string) ($input['area_name'] ?? ''));
        $lat      = (float) ($input['lat'] ?? 0);
        $lng      = (float) ($input['lng'] ?? 0);

        if ($labelBn === '' || $lat === 0.0 || $lng === 0.0) {
            json_response(['ok' => false, 'message' => 'ঠিকানা, Lat এবং Lng সঠিকভাবে দিন'], 422);
        }

        $data = [
            'label_bn'  => $labelBn,
            'area_name' => $areaName !== '' ? $areaName : null,
            'lat'       => $lat,
            'lng'       => $lng,
        ];

        if ($id > 0) {
            db_update($pdo, 'locations', $data, 'id = :id', ['id' => $id]);
            json_response(['ok' => true, 'message' => 'লোকেশন আপডেট হয়েছে']);
        } else {
            $newId = db_insert($pdo, 'locations', $data);
            json_response(['ok' => true, 'message' => 'নতুন লোকেশন যুক্ত হয়েছে', 'id' => $newId]);
        }
    }

    if ($action === 'delete_location') {
        $id = (int) ($input['id'] ?? 0);
        if ($id <= 0) json_response(['ok' => false, 'message' => 'অবৈধ আইডি'], 422);
        $stmt = $pdo->prepare('DELETE FROM locations WHERE id = :id');
        $stmt->execute(['id' => $id]);
        json_response(['ok' => true, 'message' => 'লোকেশন মুছে ফেলা হয়েছে']);
    }

    /*--------------------------------------
      Users & Drivers (Add / Status Toggle)
    --------------------------------------*/
    if ($action === 'save_user') {
        $fullName = trim((string) ($input['full_name'] ?? ''));
        $phone    = trim((string) ($input['phone'] ?? ''));
        $role     = trim((string) ($input['role'] ?? 'driver'));

        if ($fullName === '' || $phone === '' || !in_array($role, ['rider_passenger', 'driver', 'admin'], true)) {
            json_response(['ok' => false, 'message' => 'নাম, ফোন নম্বর এবং সঠিক রোল দিন'], 422);
        }

        $newId = db_insert($pdo, 'users', [
            'full_name' => $fullName,
            'phone'     => $phone,
            'role'      => $role,
            'status'    => 'active',
        ]);
        json_response(['ok' => true, 'message' => 'নতুন ইউজার যুক্ত হয়েছে', 'id' => $newId]);
    }

    if ($action === 'toggle_user_status') {
        $id     = (int) ($input['id'] ?? 0);
        $status = (string) ($input['status'] ?? 'active');
        if ($id <= 0 || !in_array($status, ['active', 'suspended'], true)) {
            json_response(['ok' => false, 'message' => 'অবৈধ তথ্য'], 422);
        }
        db_update($pdo, 'users', ['status' => $status], 'id = :id', ['id' => $id]);
        json_response(['ok' => true, 'message' => 'ইউজার স্ট্যাটাস আপডেট হয়েছে']);
    }

    /*--------------------------------------
      Rides (Assign Driver / Update Status)
    --------------------------------------*/
    if ($action === 'assign_driver') {
        $rideId   = (int) ($input['ride_id'] ?? 0);
        $driverId = (int) ($input['driver_id'] ?? 0);
        if ($rideId <= 0 || $driverId <= 0) {
            json_response(['ok' => false, 'message' => 'রাইড এবং ড্রাইভার নির্বাচন করুন'], 422);
        }
        $stmt = $pdo->prepare('SELECT status FROM rides WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $rideId]);
        $ride = $stmt->fetch();
        if (!$ride) json_response(['ok' => false, 'message' => 'রাইড পাওয়া যায়নি'], 404);

        $newStatus = $ride['status'] === 'searching' ? 'accepted' : $ride['status'];
        db_update($pdo, 'rides', ['driver_id' => $driverId, 'status' => $newStatus], 'id = :id', ['id' => $rideId]);
        db_insert($pdo, 'ride_status_logs', [
            'ride_id'     => $rideId,
            'from_status' => $ride['status'],
            'to_status'   => $newStatus,
            'changed_by'  => 3,
            'note'        => "Admin assigned driver_id={$driverId}",
        ]);
        json_response(['ok' => true, 'message' => 'ড্রাইভার অ্যাসাইন করা হয়েছে']);
    }

    if ($action === 'update_ride_status') {
        $rideId    = (int) ($input['ride_id'] ?? 0);
        $newStatus = trim((string) ($input['status'] ?? ''));
        $payStatus = trim((string) ($input['payment_status'] ?? ''));

        $allowedStatus = ['quoted', 'searching', 'accepted', 'ongoing', 'completed', 'cancelled'];
        $allowedPay    = ['unpaid', 'paid', 'refunded'];

        if ($rideId <= 0 || !in_array($newStatus, $allowedStatus, true)) {
            json_response(['ok' => false, 'message' => 'অবৈধ রাইড স্ট্যাটাস'], 422);
        }

        $stmt = $pdo->prepare('SELECT status, estimated_fare FROM rides WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $rideId]);
        $ride = $stmt->fetch();
        if (!$ride) json_response(['ok' => false, 'message' => 'রাইড পাওয়া যায়নি'], 404);

        $data = ['status' => $newStatus];
        if (in_array($payStatus, $allowedPay, true)) {
            $data['payment_status'] = $payStatus;
        }
        if ($newStatus === 'completed') {
            $data['final_fare'] = $ride['estimated_fare'];
            if (!isset($data['payment_status'])) $data['payment_status'] = 'paid';
        }

        db_update($pdo, 'rides', $data, 'id = :id', ['id' => $rideId]);
        db_insert($pdo, 'ride_status_logs', [
            'ride_id'     => $rideId,
            'from_status' => $ride['status'],
            'to_status'   => $newStatus,
            'changed_by'  => 3,
            'note'        => 'Admin updated status',
        ]);
        json_response(['ok' => true, 'message' => 'রাইড স্ট্যাটাস আপডেট হয়েছে']);
    }

    json_response(['ok' => false, 'message' => 'অজানা অ্যাকশন'], 400);
} catch (Throwable $e) {
    write_log("Admin API error ({$action}): " . $e->getMessage());
    json_response(['ok' => false, 'message' => 'সার্ভার ত্রুটি: ' . $e->getMessage()], 500);
}
