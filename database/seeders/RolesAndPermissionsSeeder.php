<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\Startup\User; // Using the User model found in your project

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Note: Permissions are now seeded in PermissionV1Seeder

        // creating Roles - Using string values directly instead of Enums
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $agentRole = Role::firstOrCreate(['name' => 'agent']); // Replacing 'user' with 'agent' as requested

        // Create Admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@extbooks.com'],
            [
                'name' => 'admin',
                'mobile_no' => '03165599834',
                'password' => Hash::make('123456'),
                'hint' => '123456',
                'branch_id' => null,
            ]
        );
        $adminUser->assignRole($adminRole);


        // Create Agent user
        $agentUser = User::firstOrCreate(
            ['email' => 'agent@extbooks.com'],
            [
                'name' => 'agent',
                'mobile_no' => '033309874587',
                'password' => Hash::make('123456'),
                'hint' => '123456',
                'branch_id' => null,
            ]
        );
        $agentUser->assignRole($agentRole);

        // update cache to know about the newly created permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
