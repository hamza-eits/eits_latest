<?php

use Illuminate\Support\Facades\DB;
use Database\Seeders\Crm\SourceSeeder;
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
        Schema::create('sources', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('style_class')->nullable();
            $table->timestamps();
        });

        DB::table('sources')->insert([
            [
                'name' => 'Facebook',
                'style_class' => 'badge badge-pill badge-soft-primary font-size-11'
            ],
            [
                'name' => 'Instagram',
                'style_class' => 'badge badge-pill badge-soft-info font-size-11'
            ],
            [
                'name' => 'Twitter',
                'style_class' => 'badge badge-pill badge-soft-secondary font-size-11'
            ],
            [
                'name' => 'LinkedIn',
                'style_class' => 'badge badge-pill badge-soft-success font-size-11'
            ],
            [
                'name' => 'Google Ads',
                'style_class' => 'badge badge-pill badge-soft-warning font-size-11'
            ],
            [
                'name' => 'Referral',
                'style_class' => 'badge badge-pill badge-soft-danger font-size-11'
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sources');
    }
};
