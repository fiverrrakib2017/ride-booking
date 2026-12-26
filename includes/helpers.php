<?php
declare(strict_types=1);

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function db_insert(PDO $pdo, string $table, array $data): string
{
    $columns = array_keys($data);
    $placeholders = array_map(static fn($c) => ':' . $c, $columns);

    $sql = sprintf(
        'INSERT INTO %s (%s) VALUES (%s)',
        $table,
        implode(', ', $columns),
        implode(', ', $placeholders)
    );

    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);

    return $pdo->lastInsertId();
}

function db_update(PDO $pdo, string $table, array $data, string $where, array $params = []): int
{
    $setParts = array_map(static fn($col) => "{$col} = :set_{$col}", array_keys($data));
    $sql = sprintf('UPDATE %s SET %s WHERE %s', $table, implode(', ', $setParts), $where);

    $execParams = $params;
    foreach ($data as $col => $val) {
        $execParams['set_' . $col] = $val;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($execParams);

    return $stmt->rowCount();
}

function haversine_km(float $lat1, float $lng1, float $lat2, float $lng2): float
{
    $earthRadius = 6371.0;
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);

    $a = sin($dLat / 2) ** 2
        + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return round($earthRadius * $c * 1.35, 2);
}

function write_log(string $message): void
{
    $logDir = __DIR__ . '/../storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0775, true);
    }
    $file = $logDir . '/app-' . date('Y-m-d') . '.log';
    @file_put_contents($file, '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL, FILE_APPEND);
}
