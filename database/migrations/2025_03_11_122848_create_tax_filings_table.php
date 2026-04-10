<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tax_filings', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_no')->nullable();
            $table->date('start_month_year')->nullable();
            $table->date('end_month_year')->nullable();
            $table->date('filed_on')->nullable();
            $table->integer('is_posted')->default(0);
            $table->integer('is_voucher_created')->default(0);
            $table->decimal('sales_tax_amount', 20, 2)->nullable();
            $table->decimal('purchases_tax_amount', 20, 2)->nullable();
            $table->decimal('expenses_tax_amount', 20, 2)->nullable();
            $table->decimal('input_tax', 20, 2)->nullable();
            $table->decimal('output_tax', 20, 2)->nullable();
            $table->decimal('total_payable', 15, 2)->nullable();

            $table->timestamps();
        });

        Schema::create('tax_filing_details', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tax_filing_id')->nullable()->index();
            $table->date('date')->nullable();

            $table->string('voucher_no')->nullable();
            $table->string('code')->nullable();
            $table->string('type')->nullable();
            $table->unsignedBigInteger('chart_of_account_id')->nullable()->index();

            $table->text('narration')->nullable();
            $table->string('reference_no')->nullable();

            $table->decimal('debit', 20, 2)->nullable();
            $table->decimal('credit', 20, 2)->nullable();
            $table->unsignedBigInteger('created_by')->nullable()->index(); // ID of the user who created the record
            $table->unsignedBigInteger('updated_by')->nullable()->index(); // ID of the user who last updated the record

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tax_filing_details');
        Schema::dropIfExists('tax_filings');
    }
};
