<?php

use AlexanderPoellmann\Shipping\Data\Parcel;

it('allows unknown parcel measurements', function (): void {
    expect(get_object_vars(new Parcel))->toBe([
        'weightInGrams' => null,
        'lengthInMillimeters' => null,
        'widthInMillimeters' => null,
        'heightInMillimeters' => null,
    ]);
});

it('accepts positive parcel measurements', function (): void {
    $parcel = new Parcel(1, 1, 2, 3);

    expect($parcel->weightInGrams)->toBe(1)
        ->and($parcel->lengthInMillimeters)->toBe(1)
        ->and($parcel->widthInMillimeters)->toBe(2)
        ->and($parcel->heightInMillimeters)->toBe(3)
        ->and((new Parcel(weightInGrams: 1))->lengthInMillimeters)->toBeNull()
        ->and((new Parcel(lengthInMillimeters: 1, widthInMillimeters: 2, heightInMillimeters: 3))->weightInGrams)->toBeNull();
});

it('rejects non-positive weights', function (int $weight): void {
    expect(fn () => new Parcel(weightInGrams: $weight))
        ->toThrow(InvalidArgumentException::class, 'Parcel weight must be greater than zero when provided.');
})->with([0, -1]);

it('requires all dimensions together', function (?int $length, ?int $width, ?int $height): void {
    expect(fn () => new Parcel(lengthInMillimeters: $length, widthInMillimeters: $width, heightInMillimeters: $height))
        ->toThrow(InvalidArgumentException::class, 'Parcel dimensions must be supplied together.');
})->with([
    [1, null, null], [null, 1, null], [null, null, 1],
    [1, 1, null], [1, null, 1], [null, 1, 1],
]);

it('rejects non-positive dimensions', function (string $dimension, int $value): void {
    $dimensions = ['lengthInMillimeters' => 1, 'widthInMillimeters' => 1, 'heightInMillimeters' => 1];
    $dimensions[$dimension] = $value;

    expect(fn () => new Parcel(...$dimensions))
        ->toThrow(InvalidArgumentException::class, 'Parcel dimensions must be greater than zero when provided.');
})->with(['lengthInMillimeters', 'widthInMillimeters', 'heightInMillimeters'])->with([0, -1]);
