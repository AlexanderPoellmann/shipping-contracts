<?php

namespace AlexanderPoellmann\Shipping\Contracts;

use AlexanderPoellmann\Shipping\Data\CancellationResult;
use AlexanderPoellmann\Shipping\Data\TrackingNumber;

interface CancelsShipments
{
    public function cancelShipment(TrackingNumber $trackingNumber): CancellationResult;
}
