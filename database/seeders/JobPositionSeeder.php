<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JobPosition;

class JobPositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       



        // Ordered by typical company hierarchy
        $positions = [
            ['code' => '018901', 'title' => 'CEO / Managing Director', 'description' => 'Headquarters'],
            ['code' => '018902', 'title' => 'COO / Operations Head', 'description' => 'Regional Office'],
            ['code' => '018903', 'title' => 'CFO / Accounts Head', 'description' => 'Branch Office'],
            ['code' => '018904', 'title' => 'HR / Admin Head', 'description' => 'Support Center'],
            ['code' => '018906', 'title' => 'Technology / Engineering Lead', 'description' => 'Warehouse'],
            ['code' => '018905', 'title' => 'Sales & Marketing Head', 'description' => 'Logistics'],
            ['code' => '018908', 'title' => 'Procurement / Supply Chain', 'description' => 'Procurement Department'],
            ['code' => '018907', 'title' => 'Customer Support Lead', 'description' => 'Customer Service Center'],
            ['code' => '018909', 'title' => 'Legal / Compliance', 'description' => 'Legal Department'],
        ];

        foreach ($positions as $p) {
            JobPosition::updateOrCreate([
                'code' => $p['code'],
            ], $p);
        }
    }
}
