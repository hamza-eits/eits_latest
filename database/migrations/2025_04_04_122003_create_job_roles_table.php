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
        Schema::create('job_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('style_class')->nullable();
            $table->timestamps();
        });

        DB::table('job_roles')->insert([
            [
                'name' => 'Chief Engineer', 
                'style_class' => 'badge badge-pill badge-soft-success font-size-11'
            ],
            [
                'name' => 'Project Engineer', 
                'style_class' => 'badge badge-pill badge-soft-primary font-size-11'
            ],
            [
                'name' => 'Site Supervisor', 
                'style_class' => 'badge badge-pill badge-soft-warning font-size-11'
            ],
            [
                'name' => 'Foreman', 
                'style_class' => 'badge badge-pill badge-soft-info font-size-11'
            ],
            [
                'name' => 'Technician', 
                'style_class' => 'badge badge-pill badge-soft-secondary font-size-11'
            ],
            [
                'name' => 'Labours', 
                'style_class' => 'badge badge-pill badge-soft-dark font-size-11'
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_roles');
    }
};
