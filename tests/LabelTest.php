<?php

use AlexanderPoellmann\Shipping\Data\Label;
use AlexanderPoellmann\Shipping\Data\TrackingNumber;

it('requires a label source', function (): void {
    expect(fn () => new Label)->toThrow(InvalidArgumentException::class, 'A label must contain either a URL or document contents.');
});

it('rejects blank label URLs even when contents are supplied', function (string $url, ?string $contents): void {
    expect(fn () => new Label(url: $url, contents: $contents))
        ->toThrow(InvalidArgumentException::class, 'Label URL must not be empty when provided.');
})->with(['', " \t\n"])->with([null, '%PDF']);

it('rejects empty label contents even when a URL is supplied', function (?string $url): void {
    expect(fn () => new Label(url: $url, contents: ''))
        ->toThrow(InvalidArgumentException::class, 'Label contents must not be empty when provided.');
})->with([null, 'https://carrier.invalid/label.pdf']);

it('preserves binary label contents', function (): void {
    $contents = "\x00\xff\n";
    $label = new Label(contents: $contents);

    expect($label->contents)->toBe($contents)->and($label->url)->toBeNull();
});

it('downloads labels without mutating the original or losing metadata', function (): void {
    $number = new TrackingNumber('TRACK-123');
    $label = new Label($number, 'https://carrier.invalid/label.pdf', mimeType: 'application/pdf', format: 'pdf');
    $downloaded = $label->withContents('%PDF');

    expect($downloaded)->not->toBe($label)
        ->and($downloaded->trackingNumber)->toBe($number)
        ->and($downloaded->url)->toBe($label->url)
        ->and($downloaded->contents)->toBe('%PDF')
        ->and($downloaded->mimeType)->toBe('application/pdf')
        ->and($downloaded->format)->toBe('pdf')
        ->and($label->contents)->toBeNull();
});

it('can replace label contents and metadata', function (): void {
    $label = new Label(contents: '%PDF', mimeType: 'application/pdf', format: 'pdf');
    $updated = $label->withContents('PNG', 'image/png', 'png');

    expect($updated->contents)->toBe('PNG')
        ->and($updated->mimeType)->toBe('image/png')
        ->and($updated->format)->toBe('png')
        ->and($updated->url)->toBeNull()
        ->and($label->contents)->toBe('%PDF');
});

it('validates downloaded contents', function (): void {
    $label = new Label(url: 'https://carrier.invalid/label.pdf');

    expect(fn () => $label->withContents(''))
        ->toThrow(InvalidArgumentException::class, 'Label contents must not be empty when provided.');
});
