<?php

namespace Appetiser\SearchLocation\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

trait InteractsWithApiResponse
{
    public function __construct(private array $data)
    {
        //
    }

    protected function getValue(string $key, mixed $default = null): mixed
    {
        return data_get($this->data, $key, $default);
    }

    protected function getDate(string $key): ?Carbon
    {
        if ($date = $this->getValue($key)) {
            return Carbon::parse($date);
        }

        return null;
    }

    protected function getCollection(string $key): Collection
    {
        return collect($this->getValue($key, []));
    }
}
