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

it('defaults to no aliases', function (): void {
    $number = new TrackingNumber('000123456789');

    expect($number->aliases)->toBe([])
        ->and($number->toArray())->toBe(['value' => '000123456789', 'aliases' => []]);
});

it('trims and de-duplicates aliases while preserving their order', function (): void {
    $number = new TrackingNumber('1042348411302810212306', [' RR123456785AT ', 'CX987654321DE', 'RR123456785AT', "\tCX987654321DE\n", '0']);

    expect($number->aliases)->toBe(['RR123456785AT', 'CX987654321DE', '0']);
});

it('removes the tracking number value from its aliases', function (): void {
    $number = new TrackingNumber('1042348411302810212306', ['1042348411302810212306', ' 1042348411302810212306 ', 'RR123456785AT']);

    expect($number->aliases)->toBe(['RR123456785AT']);
});

it('reindexes aliases as a list', function (): void {
    $number = new TrackingNumber('001', ['partner' => 'RR123456785AT', 7 => 'CX987654321DE']);

    expect($number->aliases)->toBe(['RR123456785AT', 'CX987654321DE']);
});

it('rejects blank or non-string aliases', function (mixed $alias): void {
    expect(fn () => new TrackingNumber('001', ['RR123456785AT', $alias]))
        ->toThrow(InvalidArgumentException::class, 'Every tracking number alias must be a non-empty string.');
})->with(['', ' ', "\t\r\n", null, 1]);

it('keeps string and JSON output limited to the value when aliases are present', function (): void {
    $number = new TrackingNumber('000123456789', ['RR123456785AT']);

    expect((string) $number)->toBe('000123456789')
        ->and(json_encode($number, JSON_THROW_ON_ERROR))->toBe('"000123456789"')
        ->and(json_encode([$number], JSON_THROW_ON_ERROR))->toBe('["000123456789"]');
});

it('converts to an array with value and aliases', function (): void {
    $number = new TrackingNumber('000123456789', ['RR123456785AT', 'CX987654321DE']);

    expect($number->toArray())->toBe([
        'value' => '000123456789',
        'aliases' => ['RR123456785AT', 'CX987654321DE'],
    ]);
});

it('checks whether a code is an alias', function (): void {
    $number = new TrackingNumber('000123456789', [' RR123456785AT ']);

    expect($number->hasAlias('RR123456785AT'))->toBeTrue()
        ->and($number->hasAlias('000123456789'))->toBeFalse()
        ->and($number->hasAlias('CX987654321DE'))->toBeFalse()
        ->and($number->hasAlias('rr123456785at'))->toBeFalse();
});
