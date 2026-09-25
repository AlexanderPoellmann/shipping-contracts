<?php

use AlexanderPoellmann\Shipping\Data\Address;

it('preserves address and contact details', function (): void {
    $address = new Address(
        name: ' Example GmbH ',
        street: 'Main Street',
        postalCode: '0010',
        city: 'Vienna',
        countryCode: 'at',
        name2: 'Department',
        houseNumber: '42a',
        additional: 'Floor 2',
        contactPerson: 'Alex',
        phone: '+43 123',
        email: 'alex@example.com',
    );

    expect(get_object_vars($address))->toBe([
        'name' => ' Example GmbH ',
        'street' => 'Main Street',
        'postalCode' => '0010',
        'city' => 'Vienna',
        'countryCode' => 'at',
        'name2' => 'Department',
        'houseNumber' => '42a',
        'additional' => 'Floor 2',
        'contactPerson' => 'Alex',
        'phone' => '+43 123',
        'email' => 'alex@example.com',
    ]);
});

it('rejects blank required address fields', function (string $field, string $value): void {
    $arguments = ['name' => 'Example', 'street' => 'Main Street', 'postalCode' => '1010', 'city' => 'Vienna', 'countryCode' => 'AT'];
    $arguments[$field] = $value;

    expect(fn () => new Address(...$arguments))->toThrow(InvalidArgumentException::class, 'Name, street, postal code, and city are required.');
})->with(['name', 'street', 'postalCode', 'city'])->with(['', " \t\n"]);

it('rejects malformed country codes', function (string $countryCode): void {
    expect(fn () => new Address('Example', 'Main Street', '1010', 'Vienna', $countryCode))
        ->toThrow(InvalidArgumentException::class, 'Country code must contain exactly two ASCII letters.');
})->with(['', 'A', 'AUT', '12', ' AT', "AT\n", 'ÄT']);
