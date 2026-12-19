<?php

namespace Tests\Feature\Access;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolesAndPermissionsSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_it_creates_the_three_roles(): void
    {
        $this->assertEqualsCanonicalizing(
            ['head_of_hr', 'hr_admin', 'hr_employee'],
            Role::pluck('name')->all(),
        );
    }

    public function test_head_of_hr_has_every_permission(): void
    {
        $user = User::factory()->create()->assignRole('head_of_hr');

        $this->assertCount(Permission::count(), $user->getAllPermissions());
        $this->assertTrue($user->can('users.manage'));
        $this->assertTrue($user->can('roles.manage'));
    }

    public function test_hr_admin_cannot_manage_administrators_or_privileges(): void
    {
        $user = User::factory()->create()->assignRole('hr_admin');

        $this->assertTrue($user->can('employees.delete'));
        $this->assertTrue($user->can('settings.manage'));
        $this->assertFalse($user->can('users.manage'));
        $this->assertFalse($user->can('roles.manage'));
    }

    public function test_hr_employee_can_issue_leaves_but_not_approve_them(): void
    {
        $user = User::factory()->create()->assignRole('hr_employee');

        $this->assertTrue($user->can('leaves.create'));
        $this->assertTrue($user->can('reports.view'));
        $this->assertFalse($user->can('leaves.approve'));
        $this->assertFalse($user->can('employees.delete'));
        $this->assertFalse($user->can('settings.manage'));
    }

    public function test_running_it_again_changes_nothing(): void
    {
        $before = Permission::count();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->assertSame($before, Permission::count());
        $this->assertSame(3, Role::count());
    }

    public function test_it_removes_permissions_dropped_from_the_config(): void
    {
        config(['access.permissions' => array_values(array_diff(config('access.permissions'), ['ai.view']))]);

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->assertFalse(Permission::where('name', 'ai.view')->exists());
    }
}
