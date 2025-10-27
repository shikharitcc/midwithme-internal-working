<?php

namespace Appetiser\Blocking\Factories;

use Appetiser\Blocking\Models\Blocked;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\Appetiser\Blocking\Models\Blocked>
 */
class BlockedFactory extends Factory
{
    protected $model = Blocked::class;

    public function definition(): array
    {
        return [
            //
        ];
    }
}
