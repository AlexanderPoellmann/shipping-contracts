<?php

namespace AlexanderPoellmann\Shipping\Contracts;

use AlexanderPoellmann\Shipping\Data\Shipment;
use AlexanderPoellmann\Shipping\Data\ShipmentResult;

interface CreatesShipments
{
    public function createShipment(Shipment $shipment): ShipmentResult;
}
