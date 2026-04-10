<?php

namespace Database\Seeders\Crm;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
}
