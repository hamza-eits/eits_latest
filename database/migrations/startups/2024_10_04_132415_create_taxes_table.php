<?php

use Illuminate\Support\Facades\Schema;
use Database\Seeders\Startups\TaxSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('taxes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('rate', 10, 2)->default(0);
            $table->boolean('is_active')->default(1);
            $table->unsignedBigInteger('created_by')->nullable()->index(); // ID of the user who created the record
            $table->unsignedBigInteger('updated_by')->nullable()->index(); // ID of the user who last updated the record
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->unsignedBigInteger('business_id')->nullable()->index();
            $table->timestamps();
        });

        // Artisan::call('db:seed', [
        //     '--class' => TaxSeeder::class
        // ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('taxes');
    }
};
