<?php

namespace AlexanderPoellmann\Shipping\Data;

use InvalidArgumentException;
use JsonSerializable;
use Stringable;

final readonly class TrackingNumber implements JsonSerializable, Stringable
{
    /** @var list<string> */
    public array $aliases;

    /**
     * @param  array<array-key, string>  $aliases  Further codes of the same parcel. Trimmed, de-duplicated and reindexed; the value itself is removed.
     */
    public function __construct(public string $value, array $aliases = [])
    {
        if (trim($this->value) === '') {
            throw new InvalidArgumentException('Tracking number must not be empty.');
        }

        $normalized = [];

        foreach ($aliases as $alias) {
            if (! is_string($alias) || trim($alias) === '') {
                throw new InvalidArgumentException('Every tracking number alias must be a non-empty string.');
            }

            $alias = trim($alias);

            if ($alias !== $this->value && ! in_array($alias, $normalized, true)) {
                $normalized[] = $alias;
            }
        }

        $this->aliases = $normalized;
    }

    public function hasAlias(string $code): bool
    {
        return in_array($code, $this->aliases, true);
    }

    /**
     * @return array{value: string, aliases: list<string>}
     */
    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'aliases' => $this->aliases,
        ];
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
