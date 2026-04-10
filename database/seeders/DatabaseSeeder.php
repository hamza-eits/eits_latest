<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Call all startup seeders
        $this->call([
            // \Database\Seeders\Startups\UserSeeder::class,
            // \Database\Seeders\Startups\PermissionSeeder::class,
            // \Database\Seeders\Startups\CompanySeeder::class,
            \Database\Seeders\Startups\BrandSeeder::class,
            \Database\Seeders\Startups\CategorySeeder::class,
            \Database\Seeders\Startups\TaxSeeder::class,
            \Database\Seeders\Startups\UnitSeeder::class,
            \Database\Seeders\Startups\WarehouseSeeder::class,
            \Database\Seeders\Startups\PartySeeder::class,
            \Database\Seeders\Startups\CustomerTermSeeder::class,
        ]);

        // Call all CRM seeders
        $this->call([
            // \Database\Seeders\Crm\SourceSeeder::class,
            // \Database\Seeders\Crm\StatusSeeder::class,
            // \Database\Seeders\Crm\QualifiedStatusSeeder::class,
            // \Database\Seeders\Crm\CampaignSeeder::class,
            // \Database\Seeders\Crm\LeadSeeder::class,
            // \Database\Seeders\Crm\LeadActivitySeeder::class,
            // \Database\Seeders\Crm\jobSeeder::class,
        ]);

        // Call all Accounting seeders
        // $this->call([
        //     \Database\Seeders\Accounting\ChartOfAccountSeeder::class,
        //     \Database\Seeders\Accounting\VoucherTypeSeeder::class,
        // ]);
    }
}
