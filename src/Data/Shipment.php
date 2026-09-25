<?php

namespace AlexanderPoellmann\Shipping\Data;

use DateTimeInterface;
use InvalidArgumentException;

final readonly class Shipment
{
    /** @var non-empty-list<Parcel> */
    public array $parcels;

    /**
     * @param  array<array-key, Parcel>  $parcels  Reindexed to a non-empty list.
     */
    public function __construct(
        public Address $sender,
        public Address $recipient,
        array $parcels,
        public ?string $reference = null,
        public ?DateTimeInterface $shippingDate = null,
    ) {
        if ($parcels === []) {
            throw new InvalidArgumentException('A shipment must contain at least one parcel.');
        }

        foreach ($parcels as $parcel) {
            if (! $parcel instanceof Parcel) {
                throw new InvalidArgumentException('Every shipment parcel must be an instance of Parcel.');
            }
        }

        $this->parcels = array_values($parcels);
    }
}
