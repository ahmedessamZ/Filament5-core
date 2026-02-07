<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddAllPermissionsToAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:add-permissions {identifier : The email or ID of the admin user} {--id : Treat identifier as user ID instead of email} {--role=Super Admin : The role name to create/assign}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add all permissions to a specific admin user via role assignment';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $identifier = $this->argument('identifier');
        $useId = $this->option('id');
        $roleName = $this->option('role');

        // Find the user by email or ID
        if ($useId) {
            $user = Admin::find($identifier);
            if (!$user) {
                $this->error("User with ID '{$identifier}' not found.");
                return 1;
            }
        } else {
            $user = Admin::where('email', $identifier)->first();
            if (!$user) {
                $this->error("User with email '{$identifier}' not found.");
                return 1;
            }
        }

        $this->info("Processing user: {$user->name} ({$user->email})");

        // Check if role exists
        $role = Role::where('name', $roleName)->first();

        if ($role) {
            $this->info("Role '{$roleName}' already exists.");

            // Check if role has all permissions
            $allPermissions = Permission::all();
            $rolePermissions = $role->permissions;

            if ($allPermissions->count() > $rolePermissions->count()) {
                $this->info("Role doesn't have all permissions. Adding missing permissions...");
                $role->givePermissionTo($allPermissions);
                $this->info("All permissions added to existing role.");
            } else {
                $this->info("Role already has all available permissions.");
            }
        } else {
            $this->info("Role '{$roleName}' doesn't exist. Creating new role...");

            // Create new role
            $role = Role::create(['name' => $roleName, "guard_name" => "admin"]);
            $this->info("Role '{$roleName}' created successfully.");

            // Get all permissions
            $allPermissions = Permission::all();

            if ($allPermissions->isEmpty()) {
                $this->error('No permissions found in the system. Please run: php artisan shield:generate --all');
                return 1;
            }

            // Assign all permissions to the role
            $role->givePermissionTo($allPermissions);
            $this->info("All {$allPermissions->count()} permissions assigned to role '{$roleName}'.");
        }

        // Check if user already has the role
        if ($user->hasRole($roleName)) {
            $this->info("User already has the '{$roleName}' role.");
        } else {
            // Assign role to user
            $user->syncRoles([]);
            $user->assignRole($roleName);
            $this->info("Role '{$roleName}' assigned to user successfully!");
        }

        // Display summary
        $this->newLine();
        $this->info("=== SUMMARY ===");
        $this->info("User: {$user->name} ({$user->email})");
        $this->info("Role: {$roleName}");
        $this->info("Total Permissions: " . $role->permissions()->count());

        if ($this->option('verbose')) {
            $this->newLine();
            $this->info("Permissions in role:");
            foreach ($role->permissions as $permission) {
                $this->line("- {$permission->name}");
            }
        }

        $this->newLine();
        $this->info("✅ Operation completed successfully!");

        return 0;
    }
}