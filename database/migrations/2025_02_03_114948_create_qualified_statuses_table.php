<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Database\Seeders\Crm\QualifiedStatusSeeder;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('qualified_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('style_class')->nullable();
            $table->timestamps();
        });

        DB::table('qualified_statuses')->insert([
            [
                'name' => 'No Response',
                'style_class' => 'badge badge-pill badge-soft-info font-size-11'
            ],
            [
                'name' => 'High Price',
                'style_class' => 'badge badge-pill badge-soft-warning font-size-11'
            ],
            [
                'name' => 'Competitor',
                'style_class' => 'badge badge-pill badge-soft-danger font-size-11'
            ],
            [
                'name' => 'Closed',
                'style_class' => 'badge badge-pill badge-soft-success font-size-11'
            ],

        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qualified_statuses');
    }
};
