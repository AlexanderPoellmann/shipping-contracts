<?php

namespace AlexanderPoellmann\Shipping\Data;

use InvalidArgumentException;

final readonly class Address
{
    public function __construct(
        public string $name,
        public string $street,
        public string $postalCode,
        public string $city,
        public string $countryCode,
        public ?string $name2 = null,
        public ?string $houseNumber = null,
        public ?string $additional = null,
        public ?string $contactPerson = null,
        public ?string $phone = null,
        public ?string $email = null,
    ) {
        if (trim($this->name) === '' || trim($this->street) === '' || trim($this->postalCode) === '' || trim($this->city) === '') {
            throw new InvalidArgumentException('Name, street, postal code, and city are required.');
        }

        if (preg_match('/\A[A-Za-z]{2}\z/', $this->countryCode) !== 1) {
            throw new InvalidArgumentException('Country code must contain exactly two ASCII letters.');
        }
    }
}
