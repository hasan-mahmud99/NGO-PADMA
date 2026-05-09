<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $projects = [
            [
                'name' => 'Livelihood Security Program (LSP)',
                'partners' => 'OXFAM & POPI',
                'from_date' => '2007-11-01',
                'to_date' => '2014-06-01',
                'description' => 'Main activities: Group formation, awareness activities, leadership training, DRR-CCA training, IGA training, vegetable production training, duck and goat rearing training and distribution, volunteer training, tree plantation, latrine distribution, tube-well setup, tutorial center, demo plot, agriculture fair. Project location: District Sunamganj, Upazila Derai.',
                'image' => null,
            ],
            [
                'name' => 'NFPE-ESP',
                'partners' => 'BRAC',
                'from_date' => '2011-01-01',
                'to_date' => '2013-12-01',
                'description' => 'Main activities: Set up five non-formal primary schools, provide all education materials, ensure quality education at rural level. Project location: District Sunamganj, Upazila South Sunamganj.',
                'image' => null,
            ],
            [
                'name' => 'Water Sanitation and IGA Computer Training Center',
                'partners' => 'Bangladesh NGO Foundation (BNF)',
                'from_date' => '2008-03-01',
                'to_date' => '2025-02-01',
                'description' => 'Main activities: IGA training, vegetable production training, duck and goat rearing training and distribution, tube-well setup, latrine setup, computer training, awareness activities. Project location: District Sunamganj, Upazila South Sunamganj.',
                'image' => null,
            ],
            [
                'name' => 'NIRAPAD MA Project',
                'partners' => 'CARE-Bangladesh',
                'from_date' => '2003-01-01',
                'to_date' => '2003-06-01',
                'description' => 'Main activities: Birth planning sessions at community and household level, TBA training, village doctor training, teacher training, religious leader training, tea stall sessions, one-to-one counseling, wall writing. Project location: District Sunamganj, Upazila Jagannathpur.',
                'image' => null,
            ],
            [
                'name' => 'Polly Tottah Kendro (Information Service Center)',
                'partners' => 'USAID-DNet',
                'from_date' => '2008-03-01',
                'to_date' => '2010-02-01',
                'description' => 'Main activities: Awareness activities on safe mother and child care, government information services, agriculture information services, computer training, health camp, legal aid camp, sticker campaign. Project location: District Sunamganj, Upazila South Sunamganj.',
                'image' => null,
            ],
            [
                'name' => 'Empowering Local and National Humanitarian Actors (ELNHA) Project',
                'partners' => 'OXFAM & POPI',
                'from_date' => '2017-01-01',
                'to_date' => '2018-12-01',
                'description' => 'Main activities: Awareness activities, volunteer training, early warning training, SOD training, MEAL training, women forum formation workshop, flash flood talk show, lobby meeting, mock drill sessions, quarterly lead actor meetings, disaster preparedness day observation. Project location: District Sunamganj, Upazila Tahirpur.',
                'image' => null,
            ],
            [
                'name' => 'Relief & Rehabilitation',
                'partners' => 'ADAB, EPRC',
                'from_date' => '2022-07-01',
                'to_date' => '2022-10-01',
                'description' => 'Main activities: Food distribution. Project location: District Sunamganj, Upazila Shantiganj.',
                'image' => null,
            ],
        ];

        foreach ($projects as $project) {
            $existing = DB::table('projects')->where('name', $project['name'])->first();

            if ($existing) {
                DB::table('projects')->where('id', $existing->id)->update([
                    'partners' => $project['partners'],
                    'from_date' => $project['from_date'],
                    'to_date' => $project['to_date'],
                    'description' => $project['description'],
                    'image' => $existing->image ?? $project['image'],
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('projects')->insert([
                    'name' => $project['name'],
                    'partners' => $project['partners'],
                    'from_date' => $project['from_date'],
                    'to_date' => $project['to_date'],
                    'description' => $project['description'],
                    'image' => $project['image'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('projects')->whereIn('name', [
            'Livelihood Security Program (LSP)',
            'NFPE-ESP',
            'Water Sanitation and IGA Computer Training Center',
            'NIRAPAD MA Project',
            'Polly Tottah Kendro (Information Service Center)',
            'Empowering Local and National Humanitarian Actors (ELNHA) Project',
            'Relief & Rehabilitation',
        ])->delete();
    }
};
