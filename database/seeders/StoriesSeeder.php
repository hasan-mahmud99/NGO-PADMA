<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $stories = [
            [
                'title' => 'Rebuilding Hope After the Floods',
                'description' => 'After severe flooding disrupted livelihoods, PADMA worked with the community to restore safe spaces, strengthen preparedness, and support families as they rebuilt. This story highlights resilience, community leadership, and the impact of timely humanitarian support.',
                'image' => 'Photo-1.jpg',
                'beneficiary_name' => 'Ayesha Begum',
                'date' => Carbon::now()->subDays(60)->toDateString(),
            ],
            [
                'title' => 'A Volunteer-Led Response That Saved Time',
                'description' => 'Local volunteers played a critical role in identifying needs quickly and coordinating support. Through training and community engagement, the response became faster, more inclusive, and better targeted for those most at risk.',
                'image' => 'Volunteer-1.jfif',
                'beneficiary_name' => 'Rafiqul Islam',
                'date' => Carbon::now()->subDays(35)->toDateString(),
            ],
            [
                'title' => 'Turning Vulnerability Into Community Strength',
                'description' => 'With focused support in education, health, and livelihood opportunities, families moved from crisis to stability. This success story captures how consistent engagement and practical interventions can help communities grow stronger over time.',
                'image' => 'Impact.jfif',
                'beneficiary_name' => 'Shirin Akter',
                'date' => Carbon::now()->subDays(14)->toDateString(),
            ],
        ];

        foreach ($stories as $story) {
            DB::table('stories')->updateOrInsert(
                ['title' => $story['title']],
                array_merge($story, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }
}
