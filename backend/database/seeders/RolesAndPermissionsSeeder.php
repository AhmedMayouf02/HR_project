<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Syncs config/access.php to the database. Safe to run again after editing it.
 *
 * In a role's list, "*" means every permission and "!name" removes one.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $all = config('access.permissions');

        foreach ($all as $name) {
            Permission::findOrCreate($name, 'web');
        }

        Permission::where('guard_name', 'web')->whereNotIn('name', $all)->delete();

        foreach (config('access.roles') as $role => $rules) {
            Role::findOrCreate($role, 'web')->syncPermissions($this->grantedPermissions($rules, $all));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * @param  list<string>  $rules
     * @param  list<string>  $all
     * @return list<string>
     */
    private function grantedPermissions(array $rules, array $all): array
    {
        $granted = in_array('*', $rules, true) ? $all : [];

        foreach ($rules as $rule) {
            if ($rule === '*') {
                continue;
            }

            if (Str::startsWith($rule, '!')) {
                $granted = array_diff($granted, [Str::after($rule, '!')]);
            } elseif (in_array($rule, $all, true)) {
                $granted[] = $rule;
            } else {
                throw new \InvalidArgumentException("Unknown permission [{$rule}] in config/access.php.");
            }
        }

        return array_values(array_unique($granted));
    }
}
