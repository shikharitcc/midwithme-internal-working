<?php

namespace Appetiser\Blocking\Tests\Feature\Controllers\V1\BlockController;

use Appetiser\Auth\Models\User;
use Appetiser\Blocking\Models\Interfaces\Blockable;
use Appetiser\Job\Models\Job;
use Tests\TestCase;

class BlockTest extends TestCase
{
    /**
     * @group BlockingModule
     */
    public function testBlockJob(): void
    {
        if (! class_exists(Job::class)) {
            $this->markTestSkipped('Skipping this because the Job model does not exist.');
        }

        if (! ((new Job) instanceof Blockable)) {
            $this->markTestSkipped('Skipping this because the Job model is not blockable.');
        }

        $user = User::factory()->create();

        $job = Job::factory()
            ->create();

        $this->actingAs($user)
            ->post('/api/v1/block', [
                'blocked_type' => 'jobs',
                'blocked_id' => $job->id,
            ])
            ->assertOk();

        $this->assertDatabaseHas('blocked', [
            'blocker_type' => User::class,
            'blocker_id' => $user->id,
            'blocked_type' => Job::class,
            'blocked_id' => $job->id,
        ]);

        $this->assertTrue($job->isBlockedFor($user));
    }
}
