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
        Schema::create('invoice_masters', function (Blueprint $table) {
            $table->id();


            $table->date('date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('type')->nullable();
            $table->string('invoice_no');
            $table->string('reference_no')->nullable();
            $table->integer('version_no')->nullable()->default(0);

            $table->unsignedBigInteger('supplier_id')->nullable()->index();
            $table->unsignedBigInteger('customer_id')->nullable()->index();
            $table->unsignedBigInteger('saleman_id')->nullable()->index();
            $table->unsignedBigInteger('agent_id')->nullable()->index();

            $table->decimal('total_quantity', 15, 2)->nullable();
            $table->decimal('total_gross_amount', 15, 2)->nullable();
            $table->decimal('total_net_amount', 15, 2)->nullable();
            $table->decimal('item_total_amount', 15, 2)->nullable();

            $table->decimal('total_project_cost', 15, 2)->nullable();

            $table->decimal('total_margin_percentage', 15, 2)->nullable();
            $table->decimal('total_margin_amount', 15, 2)->nullable();

            $table->decimal('total_margin_after_vender_vat', 15, 2)->nullable();
            $table->decimal('total_margin_percentage_after_vender_vat', 15, 2)->nullable();

            $table->string('discount_type', 50)->nullable();
            $table->decimal('discount_value', 15, 2)->nullable();
            $table->decimal('total_discount_amount', 15, 2)->nullable();

            $table->decimal('total_after_discount', 15, 2)->nullable();



            $table->string('tax_type', 50)->nullable();
            $table->decimal('tax_value', 15, 2)->nullable();
            $table->decimal('total_tax_amount', 15, 2)->nullable();


            $table->decimal('grand_total', 15, 2)->nullable();

            $table->decimal('total_material_cost', 15, 2)->nullable();
            $table->decimal('labour_cost', 15, 2)->nullable();
            $table->decimal('transport_cost', 15, 2)->nullable();
            $table->decimal('material_delivery_cost', 15, 2)->nullable();

            $table->string('status')->nullable();

            $table->unsignedBigInteger('lead_id')->nullable()->index();

            $table->unsignedBigInteger('reference_boq_id')->nullable()->index(); //one boq can will only have one invoice
            $table->unsignedBigInteger('reference_sale_invoice_id')->nullable()->index(); //one sale invoice can will only have one boq

            $table->unsignedBigInteger('tax_filing_id')->nullable()->index();
            $table->integer('is_tax_filed')->default(0);
            $table->integer('is_locked')->default(0);
            $table->integer('is_posted')->default(0);
            $table->integer('is_knocked_off')->default(0);
            $table->integer('is_revised')->default(0);
            $table->unsignedBigInteger('created_by')->nullable()->index(); // ID of the user who created the record
            $table->unsignedBigInteger('updated_by')->nullable()->index(); // ID of the user who last updated the record
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->unsignedBigInteger('business_id')->nullable()->index();
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->mediumText('customer_terms')->nullable();

            $table->timestamps();

            $table->unique(['invoice_no', 'version_no']);
        });


        Schema::create('invoice_details', function (Blueprint $table) {
            $table->id();

            $table->date('date')->nullable();
            $table->unsignedBigInteger('invoice_master_id')->index();

            $table->string('type')->nullable();
            $table->string('invoice_no')->nullable();

            $table->unsignedBigInteger('service_type_id')->nullable()->index();
            $table->unsignedBigInteger('item_id')->nullable()->index();

            $table->decimal('quantity', 15, 2)->nullable();
            $table->boolean('is_lump_sum')->nullable()->default(0);

            $table->decimal('purchase_unit_price', 15, 2)->nullable();
            $table->decimal('cost_unit_price', 15, 2)->nullable();
            $table->decimal('selling_unit_price', 15, 2)->nullable();
            $table->decimal('unit_margin_percentage', 15, 2)->nullable();
            $table->decimal('unit_margin_amount', 15, 2)->nullable();
            $table->decimal('cost_amount', 15, 2)->nullable();
            $table->decimal('margin_amount', 15, 2)->nullable();
            $table->decimal('gross_amount', 15, 2)->nullable();
            $table->decimal('net_amount', 15, 2)->nullable();

            $table->string('tax_type', 15, 2)->nullable();
            $table->decimal('tax_rate', 15, 2)->nullable();
            $table->decimal('tax_amount', 15, 2)->nullable();

            $table->decimal('total', 15, 2)->nullable();
            $table->string('engg_description')->nullable();

            // $table->string('discount_type')->nullable();
            // $table->decimal('discount_value', 15, 2)->nullable();
            // $table->decimal('discount_amount', 15, 2)->nullable();  
            // $table->decimal('after_discount_total_price', 15, 2)->nullable();  

            $table->timestamps();


            $table->foreign('invoice_master_id')->references('id')->on('invoice_masters')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_details');
        Schema::dropIfExists('invoice_masters');
    }
};
