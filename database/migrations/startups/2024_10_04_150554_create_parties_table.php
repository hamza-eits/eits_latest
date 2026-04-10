<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            // $table->integer('business_id')->unsigned();
            // $table->foreign('business_id')->references('id')->on('business')->onDelete('cascade');
            $table->string('type')->index(); // customer / supplier / both
            $table->string('party_type')->nullable(); // individual or Business
            $table->string('business_name')->nullable();

            $table->string('contact_person')->nullable();
            $table->string('prefix')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();

            $table->string('mobile')->nullable();
            $table->string('alternate_number')->nullable();
            $table->string('landline')->nullable();
            $table->string('email')->nullable();

            $table->string('tax_number')->nullable();
            $table->decimal('opening_balance', 22, 4)->nullable()->default(0);
            $table->enum('pay_term_type', ['days', 'months'])->nullable();
            $table->decimal('credit_limit', 22, 4)->nullable();

            $table->text('address_line_1')->nullable();
            $table->text('address_line_2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('zip_code')->nullable();
            $table->text('shipping_address')->nullable();
            $table->boolean('is_active')->default(1);

            $table->boolean('is_default')->default(0); //for auto selected
            $table->unsignedBigInteger('created_by')->nullable()->index(); // ID of the user who created the record
            $table->unsignedBigInteger('updated_by')->nullable()->index(); // ID of the user who last updated the record
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->unsignedBigInteger('business_id')->nullable()->index();


            // $table->integer('pay_term_number')->nullable();
            // $table->string('landmark')->nullable();
            // $table->string('position')->nullable();
            // $table->string('contact_id')->nullable();// 
            // $table->string('contact_status')->nullable();
            // $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contacts');
    }
}; /*
[
    'id',
    'branch_id',                 // optional - if multi-branch

    // Basic info
    'party_type',                // 'customer', 'supplier', 'both'
    'category',                  // 'individual', 'corporate', 'agency', etc.
    'company_name',              // for business suppliers/customers
    'contact_person_name',       // main contact person (for corporate or supplier)

    // Personal info (for individual travelers)
    'title',                     // Mr / Mrs / Ms / Dr
    'first_name',
    'middle_name',
    'last_name',
    'gender',                    // optional
    'date_of_birth',             // useful for traveler records

    // Contact info
    'phone_primary',
    'phone_secondary',
    'landline_number',
    'email',
    'website',                   // for suppliers or corporates

    // Identification
    'tax_number',                // GST / VAT / TIN

    // Financials
    'credit_limit',
    'opening_balance',
    'currency_code',             // preferred currency (e.g. USD, INR)
    'payment_term_days',        // e.g. 30 (days)

    // Address
    'address_line_1',
    'address_line_2',
    'city',
    'state',
    'country',
    'zip_code',
    'billing_address',
    'shipping_address',

    // Travel-specific info
    'frequent_flyer_number',
    'preferred_airline',

    // Emergency Contact
    'emergency_contact_person',       // Full name of emergency contact person
    'emergency_relationship',       // Relationship to the traveler (e.g., spouse, parent, friend)
    'emergency_phone',              // Primary emergency contact number
    'emergency_address',            // Optional physical address (useful for international travelers)


    // System / meta fields
    'is_active',
    'is_default',
    'created_by',    // user_id who created the record
    'updated_by',    // user_id who last updated the record
    'deleted_by',    // optional - for soft delete tracking
    'created_at',
    'updated_at',
    'deleted_at',    // soft deletes
]
*/