<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Database\Seeders\Accounting\ChartOfAccountSeeder;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');            // Account name (e.g., "Petty Cash")
            $table->string('description')->nullable(); // Optional description
            $table->integer('level');                  // Account level (e.g., 1, 2, 3, or 4)
            $table->unsignedBigInteger('parent_id')->nullable(); // Reference to parent account
            $table->enum('type', ['asset', 'liability', 'equity', 'revenue', 'expense']); // Account type
            $table->string('category')->nullable();
            $table->boolean('is_lock')->default(1);
            $table->boolean('is_active')->default(1);

            $table->unsignedBigInteger('created_by')->nullable()->index(); // ID of the user who created the record
            $table->unsignedBigInteger('updated_by')->nullable()->index(); // ID of the user who last updated the record
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->unsignedBigInteger('business_id')->nullable()->index();


            $table->foreign('parent_id')->references('id')->on('chart_of_accounts')->onDelete('cascade');
            $table->timestamps();
        });
        // Artisan::call('db:seed', [
        //     '--class' => ChartOfAccountSeeder::class
        // ]);


        DB::statement("
        
        
            INSERT INTO `chart_of_accounts` (`id`, `name`, `description`, `level`, `parent_id`, `type`, `category`, `is_lock`, `is_active`, `created_by`, `updated_by`, `branch_id`, `business_id`, `created_at`, `updated_at`) VALUES
            (100000, 'Assets', NULL, 1, NULL, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (110000, 'Current Assets', NULL, 2, 100000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (111000, 'Cash', NULL, 3, 110000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (111100, 'Cash in Hand', NULL, 4, 111000, 'asset', 'cash', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (111200, 'Petty Cash', NULL, 4, 111000, 'asset', 'cash', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (112000, 'Accounts Receivable', NULL, 3, 110000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (112100, 'Accounts Receivable - Customers', NULL, 4, 112000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (112101, 'Input Vat', NULL, 4, 112000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-08-07 10:28:04', '2025-08-07 10:28:04'),
            (113000, 'Inventory', NULL, 3, 110000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (113001, 'Inventory - Camera', NULL, 4, 113000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-10 00:47:14', '2025-08-02 10:15:31'),
            (114000, 'Bank', NULL, 3, 110000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (114001, 'ADCB', NULL, 4, 114000, 'asset', 'bank', 1, 1, NULL, NULL, NULL, NULL, '2025-03-17 13:19:49', '2025-03-17 13:19:49'),
            (120000, 'Fixed Assets', NULL, 2, 100000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (130000, 'Other Assets', NULL, 2, 100000, 'asset', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (200000, 'Liabilities', NULL, 1, NULL, 'liability', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (210000, 'Current Liabilities', NULL, 2, 200000, 'liability', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (211000, 'Accounts Payable', NULL, 3, 210000, 'liability', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (211100, 'Accounts Payable - Suppliers', NULL, 4, 211000, 'liability', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (211101, 'Output VAT', NULL, 4, 211000, 'liability', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-12 04:54:49', '2025-03-17 15:07:49'),
            (212000, 'Short-term Loans', NULL, 3, 210000, 'liability', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (220000, 'Long-term Liabilities', NULL, 2, 200000, 'liability', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (221000, 'Long-term Loans', NULL, 3, 220000, 'liability', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (300000, 'Equity', NULL, 1, NULL, 'equity', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (310000, 'Owner\'s Equity', NULL, 2, 300000, 'equity', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (320000, 'Retained Earnings', NULL, 2, 300000, 'equity', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (400000, 'Revenue', NULL, 1, NULL, 'revenue', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (410000, 'Sales Revenue', NULL, 2, 400000, 'revenue', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (420000, 'Service Revenue', NULL, 2, 400000, 'revenue', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (421000, 'IT Sector', NULL, 3, 420000, 'revenue', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-17 15:16:27', '2025-03-17 15:16:27'),
            (421001, 'Revenue - IT Services', NULL, 4, 421000, 'revenue', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-17 15:16:49', '2025-03-17 15:16:49'),
            (421002, 'Revenue - POS Software', NULL, 4, 421000, 'revenue', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-04-09 08:16:14', '2025-04-09 08:16:14'),
            (421003, 'Revenue - Travel ERP', NULL, 4, 421000, 'revenue', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-05-29 07:41:17', '2025-05-29 07:42:11'),
            (430000, 'Other Revenue', NULL, 2, 400000, 'revenue', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (500000, 'Expenses', NULL, 1, NULL, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (510000, 'Cost of Goods Sold (COGS)', NULL, 2, 500000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (511000, 'Purchase Goods', NULL, 3, 510000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-07-21 06:25:29', '2025-07-21 06:25:29'),
            (511001, 'Camera - COGS', NULL, 4, 511000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-07-21 06:25:43', '2025-08-02 10:15:50'),
            (512000, 'other Expenses', NULL, 3, 510000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-08-15 06:20:48', '2025-08-15 06:20:48'),
            (512001, 'Fuel Expense', NULL, 4, 512000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-08-15 06:20:57', '2025-08-15 06:20:57'),
            (512002, 'Extra Labour', NULL, 4, 512000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-08-15 06:21:14', '2025-08-15 06:21:14'),
            (512003, 'Parking Fee', NULL, 4, 512000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-08-15 06:21:21', '2025-08-15 06:21:21'),
            (512004, 'Rental machinery', NULL, 4, 512000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-08-15 06:21:38', '2025-08-15 06:21:38'),
            (520000, 'Operating Expenses', NULL, 2, 500000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (521000, 'Utility Expenses', NULL, 3, 520000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-17 13:54:29', '2025-03-17 13:54:29'),
            (521001, 'Water & Electricity Exp', NULL, 4, 521000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-17 13:55:25', '2025-03-17 13:55:25'),
            (521002, 'Tel - Etisalat Exp', NULL, 4, 521000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-17 13:55:41', '2025-03-17 13:59:12'),
            (521003, 'Tel - Du Exp', NULL, 4, 521000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-17 13:59:36', '2025-03-17 13:59:36'),
            (522000, 'Office Expenses', NULL, 3, 520000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-18 12:03:08', '2025-03-18 12:03:08'),
            (522001, 'Stationery Exp', NULL, 4, 522000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-18 12:03:33', '2025-03-18 12:03:33'),
            (522002, 'Mineral Water Exp', NULL, 4, 522000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-18 12:03:51', '2025-03-18 12:03:51'),
            (522003, 'Car Parking Fees', NULL, 4, 522000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-18 12:07:35', '2025-03-18 12:07:35'),
            (530000, 'Other Expenses', NULL, 2, 500000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL),
            (531000, 'Advance Tax Paid', NULL, 3, 530000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-17 15:06:52', '2025-03-17 15:06:52'),
            (531001, 'extra', NULL, 4, 531000, 'expense', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-03-17 15:07:08', '2025-08-07 10:28:19');

        
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chart_of_accounts');
    }
};
