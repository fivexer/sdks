<?php

declare(strict_types=1);

namespace Fivexer\SDK\Model;

/** Result of GET /v1/workers - the worker ids, the count and the names given to them. */
final class WorkerList
{
    /**
     * @param list<string> $workers
     * @param array<string, string> $names Worker id to name, holding only the workers somebody named
     */
    public function __construct(
        public readonly array $workers,
        public readonly int $count,
        public readonly array $names = [],
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            workers: \array_map('strval', $data['workers'] ?? []),
            count: (int) ($data['count'] ?? 0),
            names: \array_map('strval', $data['names'] ?? []),
        );
    }
}
