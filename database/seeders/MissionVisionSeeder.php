<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MissionVisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('mission_vision')->updateOrInsert(
            ['id' => 1],
            [
                'mission' => 'Our mission is to empower communities through sustainable development.',
                'vision' => 'A world where everyone has equal opportunity and access to resources.',
                'values' => 'Integrity, Compassion, Innovation, collaboration.', 
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
