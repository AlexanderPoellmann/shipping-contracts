<?php

use AlexanderPoellmann\Shipping\Data\Label;
use AlexanderPoellmann\Shipping\Data\ShipmentResult;
use AlexanderPoellmann\Shipping\Data\TrackingNumber;

it('normalizes result collections while preserving their order', function (): void {
    $first = new TrackingNumber('001');
    $second = new TrackingNumber('002');
    $label = new Label(contents: '%PDF');
    $result = new ShipmentResult(['first' => $first, 5 => $second], ['combined' => $label]);

    expect($result->trackingNumbers)->toBe([$first, $second])
        ->and($result->labels)->toBe([$label]);
});

it('allows empty result collections', function (): void {
    $result = new ShipmentResult([]);

    expect($result->trackingNumbers)->toBe([])->and($result->labels)->toBe([]);
});

it('rejects invalid result tracking numbers', function (mixed $number): void {
    expect(fn () => new ShipmentResult([new TrackingNumber('001'), $number]))
        ->toThrow(InvalidArgumentException::class, 'Every shipment tracking number must be an instance of TrackingNumber.');
})->with([null, '001', 1, fn () => new stdClass]);

it('rejects invalid result labels', function (mixed $label): void {
    expect(fn () => new ShipmentResult([], [new Label(contents: '%PDF'), $label]))
        ->toThrow(InvalidArgumentException::class, 'Every shipment label must be an instance of Label.');
})->with([null, '%PDF', 1, fn () => new stdClass]);

it('keeps tracking numbers with aliases unchanged', function (): void {
    $first = new TrackingNumber('001', ['RR123456785AT']);
    $second = new TrackingNumber('002');
    $result = new ShipmentResult([$first, $second]);

    expect($result->trackingNumbers)->toBe([$first, $second])
        ->and($result->trackingNumbers[0]->aliases)->toBe(['RR123456785AT'])
        ->and($result->trackingNumbers[1]->aliases)->toBe([]);
});
