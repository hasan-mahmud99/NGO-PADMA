<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Running DatabaseSeeder Custom Logic...');
        
        // Seed Team Members
        $teamMembers = [
            [
                'name' => 'Mr. Sazzadur Rahman',
                'designation' => 'Executive Director',
                'photo' => null, 
                'department' => 'Chief Executive',
                'bio' => 'Chief Executive of the Organization. Total Organizational Budget: Tk.5000000.00',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mr. Gulam Isdani',
                'designation' => 'Head of the Education Programme',
                'photo' => null,
                'department' => 'Education Programme',
                'bio' => 'Head of the Education Programme. Responsible for overseeing educational initiatives.',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('team_members')->insert($teamMembers);

        // Seed Programs
        $programs = [
            [
                'title' => 'Education Programme',
                'description' => 'Funding Source: BRAC. Current Year’s Budget: Tk. 500,000.00. Area Coverage: Upazila: 1, District: 1, Division: 1 (Howar area). <br/>
                Ongoing Educational Programme: Non-Formal Primary Education (NFPE) - 48 months duration, 5 centers, 150 learners (100 Female, 50 Male). <br/>
                Technical Skills Development: Computer Training (3 months duration, 10 learners, course fee 3000).',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Health and Nutrition Programme',
                'description' => 'Targeting community health and nutrition improvement.',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Water and Sanitation Programme',
                'description' => 'Improving WaSH facilities in target areas.',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Family Planning Programme',
                'description' => 'Promoting family planning and reproductive health.',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Disaster Management Programme',
                'description' => 'Preparedness and response to natural disasters.',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Income Generation and Employment Programme',
                'description' => 'Facilitating income-generating activities and employment opportunities.',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Micro Credit Programme',
                'description' => 'Providing micro-credit support for livelihood improvement.',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Emergency Relief and Rehabilitation Programme',
                'description' => 'Providing emergency relief and rehabilitation support.',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Food Security Programme',
                'description' => 'Ensuring food security for vulnerable communities.',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Women and Child Development Programme',
                'description' => 'Empowering women and ensuring child welfare.',
                'image' => null,
                'start_date' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('programs')->insert($programs);

        $educationProgramId = DB::table('programs')
            ->where('title', 'Education Programme')
            ->value('id');

        // Seed Ongoing Project (NFPE as the main one)
        DB::table('ongoing_project')->insert([
            'program_id' => $educationProgramId,
            'title' => 'Non-Formal Primary Education (NFPE)',
            'description' => 'Ongoing Educational Programme: Non-Formal Primary Education (NFPE) - 48 months duration, 5 centers, 150 learners (100 Female, 50 Male). Supported by BRAC and NCTB.',
            'image' => 'default_project.jpg', // Placeholder
        ]);

        // Seed Computer Training Project
        DB::table('ongoing_project')->insert([
            'program_id' => $educationProgramId,
            'title' => 'Computer Skills Training',
            'description' => 'Technical and Skills Development Education. 3 months duration. 10 learners (6 Male, 4 Female). Course Fee: 3000.',
            'image' => 'default_project.jpg', // Placeholder
        ]);

        $this->call(StoriesSeeder::class);
        $this->call(FaqSeeder::class);
    }
}
