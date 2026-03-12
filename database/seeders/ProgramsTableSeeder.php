<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProgramsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing data
        DB::table('programs')->truncate();

        $programs = [
            [
                'title' => 'Women Empowerment & Gender Equity',
                'description' => 'Empowering women towards building a better world by developing their capacities to ensure equal rights and opportunities. We focus on leadership development, rights awareness, and economic independence for women in rural communities.',
                'image' => 'woman_empowerment.jpg', // Placeholder, user will need to upload actual images
                'start_date' => Carbon::now()->subYears(5),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Child Rights & Education',
                'description' => 'Protecting the fundamental rights of children and ensuring access to quality education. Our initiatives include school support programs, child protection awareness, and creating safe learning environments for underprivileged children.',
                'image' => 'child_education.jpg',
                'start_date' => Carbon::now()->subYears(4),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Livelihood & Economic Development',
                'description' => 'Creating sustainable livelihood opportunities for marginalized families. We provide skills training, micro-enterprise support, and market linkages to help communities break the cycle of poverty and achieve economic self-reliance.',
                'image' => 'livelihood.jpg',
                'start_date' => Carbon::now()->subYears(3),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Health, Nutrition & WASH',
                'description' => 'Improving community health outcomes through nutrition education, access to clean water, sanitation, and hygiene (WASH) facilities. We work to reduce malnutrition and prevent waterborne diseases in vulnerable areas.',
                'image' => 'health_wash.jpg',
                'start_date' => Carbon::now()->subYears(2),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Climate Justice & Disaster Resilience',
                'description' => 'Building resilient communities capable of adapting to climate change and responding to natural disasters. Our programs focus on disaster risk reduction (DRR), climate adaptation strategies, and emergency response preparedness.',
                'image' => 'climate_resilience.jpg',
                'start_date' => Carbon::now()->subYears(2),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Youth Engagement & Advocacy',
                'description' => 'Mobilizing youth as agents of social change. We provide platforms for youth leadership, civic engagement, and advocacy on social issues, fostering a generation of responsible and active citizens.',
                'image' => 'youth_engagement.jpg',
                'start_date' => Carbon::now()->subYears(1),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('programs')->insert($programs);
    }
}
