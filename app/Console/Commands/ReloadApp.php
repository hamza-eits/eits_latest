<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ReloadApp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reload';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fresh migration and seed all data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Refreshing database...');

        // Run migrate:fresh
        Artisan::call('migrate:fresh');
        $this->output->writeln(Artisan::output());
        $this->info('migrate:fresh successful');

        // Run RolesAndPermissionsSeeder (Creates Roles & Users)
        $this->info('Seeding Roles and Permissions...');
        Artisan::call('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $this->output->writeln(Artisan::output());

        // Run db:seed (DatabaseSeeder - Startups)
        $this->info('Seeding DatabaseSeeder (Startups)...');
        Artisan::call('db:seed');
        $this->output->writeln(Artisan::output());

        // Run PermissionV1Seeder (Creates Permissions and assigns to Super Admin)
        // $this->info('Seeding PermissionV1Seeder...');
        // Artisan::call('db:seed', ['--class' => 'PermissionV1Seeder']);
        // $this->output->writeln(Artisan::output());

        // Run ServiceTypeSeeder
        $this->info('Seeding ServiceTypeSeeder...');
        Artisan::call('db:seed', ['--class' => 'Database\Seeders\ServiceTypeSeeder']);
        $this->output->writeln(Artisan::output());

        // Run SupplierSeeder
        $this->info('Seeding SupplierSeeder...');
        Artisan::call('db:seed', ['--class' => 'Database\Seeders\SupplierSeeder']);
        $this->output->writeln(Artisan::output());

        // Run Accounting Seeders
        $this->info('Seeding Accounting...');
        // ChartOfAccountSeeder and VoucherTypeSeeder are called in migrations, so skipping here to avoid duplicates
        // Artisan::call('db:seed', ['--class' => 'Database\Seeders\Accounting\ChartOfAccountSeeder']);
        // $this->output->writeln(Artisan::output());
        // Artisan::call('db:seed', ['--class' => 'Database\Seeders\Accounting\VoucherTypeSeeder']);
        // $this->output->writeln(Artisan::output());

        // Run Inventory Seeders
        $this->info('Seeding Inventory...');
        Artisan::call('db:seed', ['--class' => 'Database\Seeders\Inventory\ItemSeeder']);
        $this->output->writeln(Artisan::output());

        // Run CRM Seeders
        // $this->info('Seeding CRM...');
        // Artisan::call('db:seed', ['--class' => 'Database\Seeders\Crm\StatusSeeder']);
        // $this->output->writeln(Artisan::output());
        
        $this->info('App Reloaded Successfully!');
    }
}
