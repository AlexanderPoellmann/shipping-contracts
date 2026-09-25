<?php

namespace AlexanderPoellmann\Shipping\Data;

use InvalidArgumentException;
use JsonSerializable;
use Stringable;

final readonly class TrackingNumber implements JsonSerializable, Stringable
{
    public function __construct(public string $value)
    {
        if (trim($this->value) === '') {
            throw new InvalidArgumentException('Tracking number must not be empty.');
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }
}
