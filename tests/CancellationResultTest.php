<?php

use AlexanderPoellmann\Shipping\Data\CancellationResult;
use AlexanderPoellmann\Shipping\Data\TrackingNumber;

it('preserves the tracking number and cancellation outcome', function (bool $cancelled): void {
    $number = new TrackingNumber('TRACK-123');
    $result = new CancellationResult($number, $cancelled);

    expect($result->trackingNumber)->toBe($number)->and($result->cancelled)->toBe($cancelled);
})->with([true, false]);
