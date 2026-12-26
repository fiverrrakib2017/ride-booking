<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$input  = json_decode(file_get_contents('php://input') ?: '{}', true) ?: $_POST;
$rideId = (int) ($input['ride_id'] ?? 0);
$action = (string) ($input['action'] ?? '');

if ($rideId <= 0 || !in_array($action, ['accept', 'start', 'complete', 'cancel'], true)) {
    json_response(['ok' => false, 'message' => 'অবৈধ অ্যাকশন'], 422);
}

$stmt = $pdo->prepare('SELECT id, status, driver_id, estimated_fare FROM rides WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $rideId]);
$ride = $stmt->fetch();
if (!$ride) {
    json_response(['ok' => false, 'message' => 'রাইড পাওয়া যায়নি'], 404);
}

$pdo->beginTransaction();
try {
    $updated = 0;
    $newStatus = $ride['status'];
    $extra = [];

    if ($action === 'accept') {
        $newStatus = 'accepted';
        $updated = db_update(
            $pdo,
            'rides',
            ['status' => 'accepted', 'driver_id' => 2],
            'id = :id AND status = :curr AND driver_id IS NULL',
            ['id' => $rideId, 'curr' => 'searching']
        );
    } elseif ($action === 'start') {
        $newStatus = 'ongoing';
        $updated = db_update($pdo, 'rides', ['status' => 'ongoing'], 'id = :id AND status = :curr', ['id' => $rideId, 'curr' => 'accepted']);
    } elseif ($action === 'complete') {
        $newStatus = 'completed';
        $extra = ['final_fare' => $ride['estimated_fare'], 'payment_status' => 'paid'];
        $updated = db_update($pdo, 'rides', array_merge(['status' => 'completed'], $extra), 'id = :id AND status = :curr', ['id' => $rideId, 'curr' => 'ongoing']);
    } elseif ($action === 'cancel') {
        $newStatus = 'cancelled';
        $updated = db_update($pdo, 'rides', ['status' => 'cancelled'], 'id = :id AND status IN (:s1, :s2)', ['id' => $rideId, 's1' => 'searching', 's2' => 'accepted']);
    }

    if ($updated === 0) {
        $pdo->rollBack();
        json_response(['ok' => false, 'message' => 'বর্তমান স্ট্যাটাস থেকে এই পরিবর্তন সম্ভব নয়'], 409);
    }

    db_insert($pdo, 'ride_status_logs', [
        'ride_id'     => $rideId,
        'from_status' => $ride['status'],
        'to_status'   => $newStatus,
        'changed_by'  => 2,
        'note'        => 'Action: ' . $action,
    ]);

    $pdo->commit();
    write_log("Ride {$rideId} updated {$ride['status']} -> {$newStatus}");
    json_response(['ok' => true, 'ride_id' => $rideId, 'status' => $newStatus]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    write_log("Update status error: " . $e->getMessage());
    json_response(['ok' => false, 'message' => 'স্ট্যাটাস আপডেট ব্যর্থ'], 500);
}
