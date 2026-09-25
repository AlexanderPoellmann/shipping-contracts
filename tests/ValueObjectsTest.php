<?php

use AlexanderPoellmann\Shipping\Data\Address;
use AlexanderPoellmann\Shipping\Data\Label;
use AlexanderPoellmann\Shipping\Data\Parcel;
use AlexanderPoellmann\Shipping\Data\Shipment;
use AlexanderPoellmann\Shipping\Data\TrackingNumber;

it('models a carrier-neutral shipment without product or carrier option fields', function (): void {
    $address = new Address('Example GmbH', 'Main Street', '1010', 'Vienna', 'AT');
    $parcel = new Parcel(weightInGrams: 1200, lengthInMillimeters: 300, widthInMillimeters: 200, heightInMillimeters: 100);

    $shipment = new Shipment($address, $address, [$parcel], reference: 'ORDER-42');

    expect($shipment->parcels)->toHaveCount(1)
        ->and($shipment->reference)->toBe('ORDER-42')
        ->and(property_exists($shipment, 'service'))->toBeFalse()
        ->and(property_exists($shipment, 'carrierOptions'))->toBeFalse();
});

it('keeps tracking validation carrier neutral', function (): void {
    $trackingNumber = new TrackingNumber('TRACK-123');

    expect((string) $trackingNumber)->toBe('TRACK-123');
});

it('supports remote labels becoming downloaded labels', function (): void {
    $label = new Label(new TrackingNumber('TRACK-123'), url: 'https://carrier.invalid/label.pdf', format: 'pdf');
    $downloaded = $label->withContents('%PDF', 'application/pdf');

    expect($downloaded->url)->toBe($label->url)
        ->and($downloaded->contents)->toBe('%PDF')
        ->and($downloaded->mimeType)->toBe('application/pdf');
});
