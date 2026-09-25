<?php

namespace AlexanderPoellmann\Shipping\Data;

final readonly class CancellationResult
{
    public function __construct(
        public TrackingNumber $trackingNumber,
        public bool $cancelled,
    ) {}
}
