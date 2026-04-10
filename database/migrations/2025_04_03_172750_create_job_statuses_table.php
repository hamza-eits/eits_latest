<?php

use Illuminate\Support\Facades\DB;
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
        Schema::create('job_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('style_class')->nullable();
            $table->timestamps();
        });

        DB::table('job_statuses')->insert([
            [
                'name' => 'Not Started', 
                'style_class' => 'badge badge-pill badge-soft-dark font-size-11'
            ],
            [
                'name' => 'In Progress', 
                'style_class' => 'badge badge-pill badge-soft-primary font-size-11'
            ],
            [
                'name' => 'On Hold', 
                'style_class' => 'badge badge-pill badge-soft-warning font-size-11'
            ],
            [
                'name' => 'Cancelled', 
                'style_class' => 'badge badge-pill badge-soft-danger font-size-11'
            ],
            [
                'name' => 'Finished', 
                'style_class' => 'badge badge-pill badge-soft-success font-size-11'
            ],
            
           
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_statuses');
    }
};
