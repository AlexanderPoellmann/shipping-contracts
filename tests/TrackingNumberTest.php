<?php

use AlexanderPoellmann\Shipping\Data\TrackingNumber;

it('preserves tracking numbers as strings and JSON', function (string $value): void {
    $number = new TrackingNumber($value);

    expect($number->value)->toBe($value)
        ->and((string) $number)->toBe($value)
        ->and(json_decode(json_encode($number, JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR))->toBe($value);
})->with(['000123456789', 'TRACK-123/AT', '0', ' TRACK-123 ']);

it('rejects blank tracking numbers', function (string $value): void {
    expect(fn () => new TrackingNumber($value))
        ->toThrow(InvalidArgumentException::class, 'Tracking number must not be empty.');
})->with(['', ' ', "\t\r\n"]);
