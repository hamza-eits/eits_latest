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
    Schema::create('jobs', function (Blueprint $table) {
      $table->id();
      $table->string('job_no')->nullable();
      $table->string('name')->nullable();
      $table->date('start_date')->nullable();
      $table->date('end_date')->nullable();
      $table->integer('no_of_days')->nullable();
      $table->text('description')->nullable();

      $table->unsignedBigInteger('customer_id')->nullable()->index();
      $table->unsignedBigInteger('boq_id')->nullable()->index();
      $table->unsignedBigInteger('sale_invoice_id')->nullable()->index();
      $table->unsignedBigInteger('job_status_id')->nullable()->index();
      $table->unsignedBigInteger('editor_id')->nullable()->index(); //job can only be edit by assigned user 

      $table->integer('is_locked')->default(0);
      $table->integer('is_posted')->default(0);

      $table->unsignedBigInteger('created_by')->nullable()->index(); // ID of the user who created the record
      $table->unsignedBigInteger('updated_by')->nullable()->index(); // ID of the user who last updated the record
      $table->unsignedBigInteger('branch_id')->nullable()->index();
      $table->unsignedBigInteger('business_id')->nullable()->index();


      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('jobs');
  }
};
