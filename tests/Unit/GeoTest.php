<?php

use App\Support\Geo;

// المسافة بين نقطتين معروفتين (دمشق - حمص) تقريباً 140 كم
test('distanceKm calculates the distance between two points', function () {
    expect(Geo::distanceKm(33.5138, 36.2765, 33.5138, 36.2765))->toBe(0.0);

    $damascusToHoms = Geo::distanceKm(33.5138, 36.2765, 34.7324, 36.7137);
    expect($damascusToHoms)->toBeGreaterThan(130)->toBeLessThan(150);
});

// الخصوصية: الموقع يظهر تقريبياً فقط
test('approximate rounds coordinates and keeps null', function () {
    expect(Geo::approximate(33.51384567))->toBe(33.514)
        ->and(Geo::approximate(null))->toBeNull();
});
