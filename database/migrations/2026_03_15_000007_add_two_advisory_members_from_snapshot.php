<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $members = [
            [
                'name' => 'Mr. Salim Ahmed',
                'designation' => 'Board Member',
                'organization' => 'Insamlingsstiftelsen hand I hand, Torkelsgatan 16b, 753 29 Uppsala, Sweden.',
                'order' => 2,
            ],
            [
                'name' => 'Atefa Islam',
                'designation' => 'Social Welfare Secretary',
                'organization' => 'Bangladesh Mahila Parishad, Sunamganj District, Bangladesh.',
                'order' => 3,
            ],
        ];

        foreach ($members as $member) {
            $existing = DB::table('advisory_committees')->where('name', $member['name'])->first();

            if ($existing) {
                DB::table('advisory_committees')->where('id', $existing->id)->update([
                    'designation' => $member['designation'],
                    'organization' => $member['organization'],
                    'order' => $member['order'],
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('advisory_committees')->insert([
                    'name' => $member['name'],
                    'designation' => $member['designation'],
                    'organization' => $member['organization'],
                    'photo' => null,
                    'order' => $member['order'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('advisory_committees')->whereIn('name', [
            'Mr. Salim Ahmed',
            'Atefa Islam',
        ])->delete();
    }
};
