<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user has role relationship
     */
    public function test_user_has_role_relationship(): void
    {
        $role = Role::factory()->create(['name' => 'test_role']);
        $user = User::factory()->create();
        
        $user->roles()->attach($role->id);

        $this->assertTrue($user->roles->contains($role));
    }

    /**
     * Test user hasRole method
     */
    public function test_user_has_role_method(): void
    {
        $role = Role::factory()->create(['name' => 'admin']);
        $user = User::factory()->create();
        
        $user->roles()->attach($role->id);

        $this->assertTrue($user->hasRole('admin'));
        $this->assertFalse($user->hasRole('manager'));
    }

    /**
     * Test user hasAnyRole method
     */
    public function test_user_has_any_role_method(): void
    {
        $role1 = Role::factory()->create(['name' => 'admin']);
        $role2 = Role::factory()->create(['name' => 'manager']);
        $user = User::factory()->create();
        
        $user->roles()->attach($role1->id);

        $this->assertTrue($user->hasAnyRole(['admin', 'manager']));
        $this->assertFalse($user->hasAnyRole(['staff', 'supervisor']));
    }

    /**
     * Test user full name accessor
     */
    public function test_user_full_name_accessor(): void
    {
        $user = User::factory()->create([
            'name' => 'John Doe'
        ]);

        $this->assertEquals('John Doe', $user->full_name);
    }
}
