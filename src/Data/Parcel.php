<?php

namespace AlexanderPoellmann\Shipping\Data;

use InvalidArgumentException;

final readonly class Parcel
{
    public function __construct(
        public ?int $weightInGrams = null,
        public ?int $lengthInMillimeters = null,
        public ?int $widthInMillimeters = null,
        public ?int $heightInMillimeters = null,
    ) {
        if ($this->weightInGrams !== null && $this->weightInGrams <= 0) {
            throw new InvalidArgumentException('Parcel weight must be greater than zero when provided.');
        }

        $dimensions = [$this->lengthInMillimeters, $this->widthInMillimeters, $this->heightInMillimeters];
        $provided = count(array_filter($dimensions, static fn (?int $dimension): bool => $dimension !== null));

        if ($provided !== 0 && $provided !== 3) {
            throw new InvalidArgumentException('Parcel dimensions must be supplied together.');
        }

        foreach ($dimensions as $dimension) {
            if ($dimension !== null && $dimension <= 0) {
                throw new InvalidArgumentException('Parcel dimensions must be greater than zero when provided.');
            }
        }
    }
}
