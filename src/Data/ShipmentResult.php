<?php

namespace AlexanderPoellmann\Shipping\Data;

use InvalidArgumentException;

final readonly class ShipmentResult
{
    /** @var list<TrackingNumber> */
    public array $trackingNumbers;

    /** @var list<Label> */
    public array $labels;

    /**
     * @param  array<array-key, TrackingNumber>  $trackingNumbers
     * @param  array<array-key, Label>  $labels
     */
    public function __construct(
        array $trackingNumbers,
        array $labels = [],
    ) {
        foreach ($trackingNumbers as $trackingNumber) {
            if (! $trackingNumber instanceof TrackingNumber) {
                throw new InvalidArgumentException('Every shipment tracking number must be an instance of TrackingNumber.');
            }
        }

        foreach ($labels as $label) {
            if (! $label instanceof Label) {
                throw new InvalidArgumentException('Every shipment label must be an instance of Label.');
            }
        }

        $this->trackingNumbers = array_values($trackingNumbers);
        $this->labels = array_values($labels);
    }
}
