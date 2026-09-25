<?php

use AlexanderPoellmann\Shipping\Data\Address;
use AlexanderPoellmann\Shipping\Data\Parcel;
use AlexanderPoellmann\Shipping\Data\Shipment;

beforeEach(function (): void {
    $this->address = new Address('Example', 'Main Street', '1010', 'Vienna', 'AT');
});

it('normalizes parcel keys and preserves shipment details', function (): void {
    $first = new Parcel(1200);
    $second = new Parcel(800);
    $date = new DateTimeImmutable('2026-09-25');
    $shipment = new Shipment($this->address, $this->address, ['first' => $first, 5 => $second], 'ORDER-42', $date);

    expect($shipment->sender)->toBe($this->address)
        ->and($shipment->recipient)->toBe($this->address)
        ->and($shipment->parcels)->toBe([$first, $second])
        ->and($shipment->reference)->toBe('ORDER-42')
        ->and($shipment->shippingDate)->toBe($date);
});

it('requires at least one parcel', function (): void {
    expect(fn () => new Shipment($this->address, $this->address, []))
        ->toThrow(InvalidArgumentException::class, 'A shipment must contain at least one parcel.');
});

it('rejects invalid parcels even after valid ones', function (mixed $parcel): void {
    expect(fn () => new Shipment($this->address, $this->address, [new Parcel, $parcel]))
        ->toThrow(InvalidArgumentException::class, 'Every shipment parcel must be an instance of Parcel.');
})->with([null, 'parcel', 42, fn () => new stdClass]);
