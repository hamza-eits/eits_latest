<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_type_id')->nullable()->index();
            $table->string('model')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->string('image')->nullable();
            $table->string('link')->nullable();
            $table->decimal('tax_percentage', 10, 2)->nullable();
            $table->unsignedBigInteger('unit_id')->nullable()->index();
            $table->unsignedBigInteger('category_id')->nullable()->index();
            $table->unsignedBigInteger('brand_id')->nullable()->index();
            $table->boolean('is_active')->default(1);
            $table->boolean('check_stock_qty')->default(1);

            $table->unsignedBigInteger('revenue_coa_id')->nullable()->index();
            $table->unsignedBigInteger('purchase_coa_id')->nullable()->index();
            $table->unsignedBigInteger('cogs_coa_id')->nullable()->index();

            $table->unsignedBigInteger('created_by')->nullable()->index(); // ID of the user who created the record
            $table->unsignedBigInteger('updated_by')->nullable()->index(); // ID of the user who last updated the record
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->unsignedBigInteger('business_id')->nullable()->index();

            $table->timestamps();
        });


        // ...existing code...

        // DB::table('items')->insert([
        //     [
        //         'model' => 'Model A',
        //         'name' => 'Camera',
        //         'description' => 'Description for Camera',
        //         'image' => '',
        //         'link' => '',
        //         'tax_percentage' => 5.00,
        //         'unit_id' => 1,
        //         'category_id' => 1,
        //         'brand_id' => 1,
        //         'is_active' => 1,
        //         'created_by' => 1,
        //         'updated_by' => 1,
        //         'branch_id' => 1,
        //         'business_id' => 1,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'model' => 'Model B',
        //         'name' => 'Hard Disk',
        //         'description' => 'Description for Hard Disk',
        //         'image' => '',
        //         'link' => '',
        //         'tax_percentage' => 10.00,
        //         'unit_id' => 2,
        //         'category_id' => 2,
        //         'brand_id' => 2,
        //         'is_active' => 1,
        //         'created_by' => 2,
        //         'updated_by' => 2,
        //         'branch_id' => 2,
        //         'business_id' => 2,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],

        // ]);

        // ...existing code...
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
