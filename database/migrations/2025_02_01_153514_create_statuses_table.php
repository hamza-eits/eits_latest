<?php

use Illuminate\Support\Facades\DB;
use Database\Seeders\Crm\StatusSeeder;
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
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('style_class')->nullable();
            $table->timestamps();
        });

        DB::table('statuses')->insert([
            [
                'name' => 'New', 
                'style_class' => 'badge badge-pill badge-soft-primary font-size-11'
            ],
            [
                'name' => 'Contacted', 
                'style_class' => 'badge badge-pill badge-soft-info font-size-11'
            ],
            [
                'name' => 'Qualified', 
                'style_class' => 'badge badge-pill badge-soft-success font-size-11'
            ],
            [
                'name' => 'Proposal Sent', 
                'style_class' => 'badge badge-pill badge-soft-warning font-size-11'
            ],
            [
                'name' => 'Negotiation', 
                'style_class' => 'badge badge-pill badge-soft-warning font-size-11'
            ],
            [
                'name' => 'Converted', 
                'style_class' => 'badge badge-pill badge-soft-success font-size-11'
            ],
            [
                'name' => 'Lost', 
                'style_class' => 'badge badge-pill badge-soft-danger font-size-11'
            ],
            [
                'name' => 'Unqualified', 
                'style_class' => 'badge badge-pill badge-soft-secondary font-size-11'
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statuses');
    }
};
