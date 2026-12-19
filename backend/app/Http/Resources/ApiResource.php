<?php

namespace App\Http\Resources;

use Carbon\CarbonInterface;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Base class for every API resource.
 *
 * Conventions: snake_case keys, enums as their value, dates as Y-m-d,
 * timestamps as ISO 8601 in UTC. Single items are wrapped in "data".
 */
abstract class ApiResource extends JsonResource
{
    protected function date(?CarbonInterface $value): ?string
    {
        return $value?->toDateString();
    }

    protected function dateTime(?CarbonInterface $value): ?string
    {
        return $value?->utc()->toIso8601String();
    }
}
