<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Setup the test environment
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Additional setup here
    }

    /**
     * Login as a user with specific role
     */
    protected function loginAs(string $role)
    {
        $user = \App\Models\User::factory()->create();
        $roleModel = \App\Models\Role::where('name', $role)->first();
        
        if ($roleModel) {
            $user->roles()->attach($roleModel->id);
        }
        
        return $this->actingAs($user);
    }
}
