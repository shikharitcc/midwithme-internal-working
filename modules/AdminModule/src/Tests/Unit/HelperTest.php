<?php

namespace Appetiser\Admin\Tests\Unit;

use Appetiser\Admin\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HelperTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @group AdminModule
     */
    public function shouldBeAbleToGetCurrentAuthenticatedUser()
    {
        $user = $this->authenticateAdmin();

        $this->assertTrue($user->id === admin()->id);
        $this->assertEquals($user->id, admin()->id);
    }
}
