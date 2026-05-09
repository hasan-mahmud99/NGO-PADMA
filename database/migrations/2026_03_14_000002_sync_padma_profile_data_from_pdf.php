<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $mission = DB::table('mission_vision')->first();
        $missionData = [
            'vision' => 'An enlightened humanistic society with sustainable basis for livelihood.',
            'mission' => 'The mission of PADMA lies in developing, promoting and enabling the target beneficiaries involved in various programs for sustainable development.',
            'values' => 'Volunteerism, Team spirit, Committed to work, Participatory approach, Transparency & Accountability, Information sharing, Gender-friendly environment',
            'updated_at' => $now,
        ];

        if ($mission) {
            DB::table('mission_vision')->where('id', $mission->id)->update($missionData);
        } else {
            DB::table('mission_vision')->insert($missionData + ['created_at' => $now]);
        }

        $existingCommittee = DB::table('executive_committee')->get()->keyBy(function ($member) {
            return mb_strtolower(trim($member->name));
        });

        $committee = [
            ['name' => 'Mr. Biresh Chandro Roy', 'designation' => 'President', 'educational_qualification' => 'B.A', 'occupation' => 'Private Service', 'order' => 1],
            ['name' => 'Mr. Reezu Ahmed', 'designation' => 'Vice-President', 'educational_qualification' => 'B.A', 'occupation' => 'Business', 'order' => 2],
            ['name' => 'Mr. Sazzadur Rahman', 'designation' => 'General Secretary', 'educational_qualification' => 'B.A', 'occupation' => 'Social worker', 'order' => 3],
            ['name' => 'Mrs. Atika Rani', 'designation' => 'Treasurer', 'educational_qualification' => 'B.A', 'occupation' => 'Social worker', 'order' => 4],
            ['name' => 'Mr. Md Kamal Hussain', 'designation' => 'Executive Member', 'educational_qualification' => 'B.A, LLB', 'occupation' => 'Business', 'order' => 5],
            ['name' => 'Mrs. Jusna Akther', 'designation' => 'Executive Member', 'educational_qualification' => 'S.S.C', 'occupation' => 'Business', 'order' => 6],
            ['name' => 'Mr. Md Mizanur Haque Sarkar', 'designation' => 'Executive Member', 'educational_qualification' => 'B.S.S', 'occupation' => 'Social worker', 'order' => 7],
        ];

        $desiredNames = [];
        foreach ($committee as $member) {
            $desiredNames[] = $member['name'];
            $existing = $existingCommittee->get(mb_strtolower(trim($member['name'])));

            $payload = [
                'designation' => $member['designation'],
                'educational_qualification' => $member['educational_qualification'],
                'occupation' => $member['occupation'],
                'photo' => $existing->photo ?? null,
                'bio' => $existing->bio ?? null,
                'facebook' => $existing->facebook ?? null,
                'twitter' => $existing->twitter ?? null,
                'instagram' => $existing->instagram ?? null,
                'youtube' => $existing->youtube ?? null,
                'order' => $member['order'],
                'updated_at' => $now,
            ];

            if ($existing) {
                DB::table('executive_committee')->where('id', $existing->id)->update($payload);
            } else {
                DB::table('executive_committee')->insert([
                    'name' => $member['name'],
                    'created_at' => $now,
                ] + $payload);
            }
        }

        DB::table('executive_committee')->whereNotIn('name', $desiredNames)->delete();

        DB::table('legal_affilation')->delete();

        $partners = [
            'Bangladesh NGO Foundation (BNF)',
            'Work for Better Bangladesh (WBB Trust)',
            'Bangladesh Anti-Tobacco Alliance (BATA)',
            'Development Research Network (D-Net)',
            'Association of Development Agencies in Bangladesh (ADAB)',
            'Bangladesh Environmental Lawyers Association (BELA)',
            'Association for Land Reform and Development (ALRD)',
            'International Voluntary Service Bangladesh (IVS)',
            'STI-AIDS Network of Bangladesh',
        ];

        foreach ($partners as $partnerName) {
            $exists = DB::table('partners')->where('name', $partnerName)->exists();
            if (!$exists) {
                DB::table('partners')->insert([
                    'name' => $partnerName,
                    'image' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('partners')->whereIn('name', [
            'Bangladesh NGO Foundation (BNF)',
            'Work for Better Bangladesh (WBB Trust)',
            'Bangladesh Anti-Tobacco Alliance (BATA)',
            'Development Research Network (D-Net)',
            'Association of Development Agencies in Bangladesh (ADAB)',
            'Bangladesh Environmental Lawyers Association (BELA)',
            'Association for Land Reform and Development (ALRD)',
            'International Voluntary Service Bangladesh (IVS)',
            'STI-AIDS Network of Bangladesh',
        ])->delete();
    }
};