<?php

use App\Models\ItemRequest;

function requestWithStatus(string $status): ItemRequest
{
    return new ItemRequest(['status' => $status]);
}

// بيانات التواصل لا تظهر قبل قبول الطلب
test('contact is visible only after the request is accepted', function () {
    foreach (['waiting', 'rejected', 'canceled'] as $status) {
        expect(requestWithStatus($status)->contactVisible())->toBeFalse();
    }

    foreach (['approved', 'received', 'finished'] as $status) {
        expect(requestWithStatus($status)->contactVisible())->toBeTrue();
    }
});

