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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            $table->date('date')->nullable();

            $table->unsignedBigInteger('customer_id')->nullable()->index();

            $table->string('full_name')->nullable();
            $table->string('email')->nullable();
            $table->string('position')->nullable();
            $table->string('company_name')->nullable();
            $table->string('website')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('other_phone_number')->nullable();

            $table->string('lead_value')->nullable();

            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('address')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('language')->nullable();

            $table->string('description')->nullable();


            $table->string('custom1')->nullable();
            $table->string('custom2')->nullable();
            $table->string('custom3')->nullable();
            $table->string('custom4')->nullable();

            $table->string('type')->nullable(); // direct, automated, manual

            $table->unsignedBigInteger('agent_id')->nullable()->index();
            $table->unsignedBigInteger('source_id')->nullable()->index(); // facebook, instagram, google, linkedin, twitter, youtube, tiktok, snapchat, pinterest, whatsapp, email, sms, call, chat, form, other
            $table->unsignedBigInteger('status_id')->nullable()->index();
            $table->unsignedBigInteger('priority_id')->nullable()->index();

            $table->unsignedBigInteger('qualified_status_id')->nullable()->index();

            $table->unsignedBigInteger('service_id')->nullable()->index();


            $table->unsignedBigInteger('campaign_id')->nullable()->index();
            $table->unsignedBigInteger('ad_id')->nullable()->index();
            $table->unsignedBigInteger('form_id')->nullable()->index();
            $table->unsignedBigInteger('leadgen_id')->nullable()->index();
            $table->unsignedBigInteger('created_time')->nullable()->index();
            $table->unsignedBigInteger('page_id')->nullable()->index();
            $table->unsignedBigInteger('adgroup_id')->nullable()->index();



            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();

            $table->integer('is_active')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
