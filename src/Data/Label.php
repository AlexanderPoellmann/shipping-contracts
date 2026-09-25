<?php

namespace AlexanderPoellmann\Shipping\Data;

use InvalidArgumentException;

final readonly class Label
{
    public function __construct(
        public ?TrackingNumber $trackingNumber = null,
        public ?string $url = null,
        public ?string $contents = null,
        public ?string $mimeType = null,
        public ?string $format = null,
    ) {
        if ($this->url !== null && trim($this->url) === '') {
            throw new InvalidArgumentException('Label URL must not be empty when provided.');
        }

        if ($this->contents !== null && $this->contents === '') {
            throw new InvalidArgumentException('Label contents must not be empty when provided.');
        }

        if ($this->url === null && $this->contents === null) {
            throw new InvalidArgumentException('A label must contain either a URL or document contents.');
        }
    }

    public function withContents(string $contents, ?string $mimeType = null, ?string $format = null): self
    {
        return new self(
            trackingNumber: $this->trackingNumber,
            url: $this->url,
            contents: $contents,
            mimeType: $mimeType ?? $this->mimeType,
            format: $format ?? $this->format,
        );
    }
}
