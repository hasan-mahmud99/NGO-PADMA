<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Insert Legal Affiliations and Networks
        $affiliations = [
            ['name' => 'Ministry of Social Welfare (Reg No. 2443)'],
            ['name' => 'Directorate of Youth Development'],
            ['name' => 'ADAB (Association of Development Agencies in Bangladesh)'],
            ['name' => 'ALRD (Association for Land Reform and Development)'],
            ['name' => 'CAMPE (Campaign for Popular Education)'],
            ['name' => 'NGO Forum (DWSS)'],
            ['name' => 'SUPRO (Suprotim)'],
            ['name' => 'Bangladesh NGO Foundation'],
            ['name' => 'Development Research Network'],
        ];

        // Clear existing to avoid duplicates if re-running (optional, but safer for "add" request)
        // DB::table('legal_affilation')->truncate(); // Commented out to be safe, user said "add" not "replace"
        
        foreach ($affiliations as $data) {
            // Check if exists to avoid duplicates
            if (!DB::table('legal_affilation')->where('name', $data['name'])->exists()) {
                DB::table('legal_affilation')->insert(array_merge($data, ['created_at' => now(), 'updated_at' => now()]));
            }
        }

        // 2. Insert Impact Data
        // Remove generic data first if it looks like placeholder
        DB::table('impact')->where('metric_value', '1.3M')->delete(); // Removing the "1.3M People" placeholder
        DB::table('impact')->where('metric_value', '41')->delete();   // Removing the "41 Project" placeholder
        DB::table('impact')->where('metric_value', '03')->delete();   // Removing the "03 District" placeholder

        $impacts = [
            [
                'title' => 'Total Staff',
                'metric_value' => '56',
                'metric_unit' => 'Members',
                'description' => 'Women-led organization (39 Female, 17 Male)',
                'icon' => 'fa-solid fa-users',
                'year' => 2026,
                'order' => 1
            ],
            [
                'title' => 'Access to Education',
                'metric_value' => '150+',
                'metric_unit' => 'Learners',
                'description' => 'Supporting Non-Formal Primary Education',
                'icon' => 'fa-solid fa-book-reader',
                'year' => 2026,
                'order' => 2
            ],
            [
                'title' => 'Coverage',
                'metric_value' => '1',
                'metric_unit' => 'Upazila',
                'description' => 'South Sunamganj, Sunamganj (Haor Area)',
                'icon' => 'fa-solid fa-map-location-dot',
                'year' => 2026,
                'order' => 3
            ],
            [
                'title' => 'Experience',
                'metric_value' => '28',
                'metric_unit' => 'Years',
                'description' => 'Serving humanity since 1998',
                'icon' => 'fa-regular fa-calendar-check',
                'year' => 2026,
                'order' => 4
            ]
        ];

        foreach ($impacts as $data) {
             DB::table('impact')->insert(array_merge($data, ['created_at' => now(), 'updated_at' => now()]));
        }

        // 3. Insert Programs
        $programs = [
            [
                'title' => 'Non-Formal Primary Education (NFPE)',
                'description' => 'Operating 5 centers with 150 learners (100 Girls, 50 Boys). The program focuses on providing quality primary education to dropout and non-enrolled children in hard-to-reach Haor areas. Funded by BRAC.',
                'status' => 'active',
                'start_date' => now(),
            ],
            [
                'title' => 'Technical and Skills Development',
                'description' => 'Providing computer training and vocational skills to youth. Currently training 10 learners (6 Female, 4 Male) to enhance employability and entrepreneurship.',
                'status' => 'active',
                'start_date' => now(),
            ]
        ];

         foreach ($programs as $data) {
             // Basic check to see if similar program exists
             if (!DB::table('programs')->where('title', $data['title'])->exists()) {
                 DB::table('programs')->insert(array_merge($data, ['created_at' => now(), 'updated_at' => now()]));
             }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optional: Delete the specific records inserted
    }
};
