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
        

        Schema::create('priorities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('style_class')->nullable();
            $table->timestamps();
        });

        DB::table('priorities')->insert([
            [
                'name' => 'Low', 
                'style_class' => 'badge badge-pill badge-soft-info font-size-11'
            ],
            [
                'name' => 'Medium', 
                'style_class' => 'badge badge-pill badge-soft-primary font-size-11'
            ],
            [
                'name' => 'High', 
                'style_class' => 'badge badge-pill badge-soft-warning font-size-11'
            ],
            [
                'name' => 'Very High', 
                'style_class' => 'badge badge-pill badge-soft-danger font-size-11'
            ],
           
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('priorities');
    }
};
