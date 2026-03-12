<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AboutMissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        // Seed Mission Vision Values
        // Using updateOrInsert to avoid duplicates if re-run, checking by id=1 (assuming single record for site settings)
        DB::table('mission_vision')->updateOrInsert(
            ['id' => 1],
            [
                'mission' => 'Support haor communities through inclusive education, disaster preparedness and response, health and WASH services, and sustainable livelihood initiatives.',
                'vision' => 'A resilient, educated and healthy haor region where communities are empowered, safe from disaster risks, and able to build sustainable livelihoods.',
                'values' => 'Integrity, Inclusiveness, Transparency, Accountability, and Respect for Human Dignity.',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // Seed About Us
        DB::table('about_us')->updateOrInsert(
            ['id' => 1],
            [
                'description' => 'PADMA (Polly Advancement & Disaster Management Association) is a community-focused organization established to support vulnerable communities in disaster-prone and underserved areas of Bangladesh through inclusive development and disaster risk reduction. We believe in the power of community-led initiatives to bring about lasting change. Our work spans across education, healthcare, disaster resilience, and livelihood support, aiming to uplift the lives of those who need it most.',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }
}
