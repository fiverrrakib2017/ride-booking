<?php
declare(strict_types=1);

function calculate_fare(array $vehicle, float $distanceKm, int $durationMin): array
{
    $distanceKm   = max($distanceKm, 0.5);
    $durationMin  = max($durationMin, 3);
    $baseFare     = (float) $vehicle['base_fare'];
    $distanceFare = round($distanceKm * (float) $vehicle['per_km_rate'], 2);
    $timeFare     = round($durationMin * (float) $vehicle['per_min_rate'], 2);
    $subtotal     = $baseFare + $distanceFare + $timeFare;
    $totalFare    = max($subtotal, (float) $vehicle['min_fare']);

    return [
        'distance_km'    => $distanceKm,
        'duration_min'   => $durationMin,
        'base_fare'      => $baseFare,
        'distance_fare'  => $distanceFare,
        'time_fare'      => $timeFare,
        'estimated_fare' => round($totalFare, 2),
    ];
}
