<?php

namespace AlexanderPoellmann\Shipping\Contracts;

use AlexanderPoellmann\Shipping\Data\Label;

interface DownloadsLabels
{
    public function downloadLabel(Label $label): Label;
}
