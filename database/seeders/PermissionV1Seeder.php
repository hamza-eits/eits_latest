<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionV1Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define modules and their specific actions
        $modules = [
            'admin-dashboard' => ['view'],
            'lead-dashboard' => ['view'],
            
            // Accounting
            'voucher' => ['view', 'create', 'update', 'delete'],
            'expense' => ['view', 'create', 'update', 'delete'],
            'chart-of-account' => ['view', 'create', 'update', 'delete'],
            
            // CRM
            'supplier' => ['view', 'create', 'update', 'delete'],
            'customer' => ['view', 'create', 'update', 'delete'],
            'lead' => ['view', 'create', 'update', 'delete'],
            'job' => ['view', 'create', 'update', 'delete'],
            'follow-up' => ['view', 'create', 'update', 'delete'],
            'calendar' => ['view'],
            
            // Inventory
            'item' => ['view', 'create', 'update', 'delete'],
            'purchase-invoice' => ['view', 'create', 'update', 'delete'],
            'quotation' => ['view', 'create', 'update', 'delete'],
            'boq' => ['view', 'create', 'update', 'delete'],
            'pending-boq' => ['view'], 
            'sale-invoice' => ['view', 'create', 'update', 'delete'],
            'purchase-invoice-return' => ['view', 'create', 'update', 'delete'],
            
            // Settings
            'brand' => ['view', 'create', 'update', 'delete'],
            'category' => ['view', 'create', 'update', 'delete'],
            'unit' => ['view', 'create', 'update', 'delete'],
            'tax' => ['view', 'create', 'update', 'delete'],
            'user' => ['view', 'create', 'update', 'delete'],
            'role' => ['view', 'create', 'update', 'delete'],
            'service-type' => ['view', 'create', 'update', 'delete'],
            'company-info' => ['view', 'update'],
            'customer-terms' => ['view', 'create', 'update', 'delete'],
            
            // Reports
            'item-inventory-report' => ['view'],
            'lead-report' => ['view'],
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $permissionName = "{$action}-{$module}";
                Permission::firstOrCreate(['name' => $permissionName]);
            }
        }

        // Assign all permissions to 'admin' role
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo(Permission::all());
        }

        // update cache to know about the newly created permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        $this->command->info('Permissions seeded successfully!');
    }
}
