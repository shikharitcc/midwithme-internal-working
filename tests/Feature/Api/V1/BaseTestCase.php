<?php

namespace Tests\Feature\Api\V1;

use Appetiser\Auth\Models\User;
use Tests\TestCase;

class BaseTestCase extends TestCase
{
    public function createMumUser(array $params = [], $actingAs = false): User
    {
        $mum = User::factory()->mum()->create($params);
        if ($actingAs) {
            $this->actingAs($mum);
        }

        return $mum;
    }

    public function createStudentMidwifeUser(array $params = [], $actingAs = false): User
    {
        $studentMidwife = User::factory()->studentMidwife()->create($params);
        if ($actingAs) {
            $this->actingAs($studentMidwife);
        }

        return $studentMidwife;
    }

    protected function resetAuth(array $guards = null): void
    {
        $guards = $guards ?: array_keys(config('auth.guards'));

        foreach ($guards as $guard) {
            $guard = $this->app['auth']->guard($guard);

            if ($guard instanceof \Illuminate\Auth\SessionGuard) {
                $guard->logout();
            }
        }

        $protectedProperty = new \ReflectionProperty($this->app['auth'], 'guards');
        $protectedProperty->setAccessible(true);
        $protectedProperty->setValue($this->app['auth'], []);
    }
}
