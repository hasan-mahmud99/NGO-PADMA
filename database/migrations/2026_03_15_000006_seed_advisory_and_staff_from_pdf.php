<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // Seed advisory committee from user-provided snapshot.
        $advisory = [
            [
                'name' => 'Kazi Md. Abul Kalam Azad',
                'designation' => 'Executive Director',
                'organization' => 'Association of Workers for Alternative Rural Development (AWRD), Shahjalal Upashahar, Sylhet, Bangladesh.',
                'photo' => null,
                'order' => 1,
            ],
        ];

        foreach ($advisory as $member) {
            $exists = DB::table('advisory_committees')->where('name', $member['name'])->first();

            if ($exists) {
                DB::table('advisory_committees')->where('id', $exists->id)->update([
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
                    'photo' => $member['photo'],
                    'order' => $member['order'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Seed staff strength from PDF section 8.
        $staffStrength = [
            ['category' => 'Regular', 'total' => 14, 'male' => 9, 'female' => 5, 'order' => 1],
            ['category' => 'Part-time', 'total' => 3, 'male' => 2, 'female' => 1, 'order' => 2],
            ['category' => 'Volunteers', 'total' => 20, 'male' => 14, 'female' => 6, 'order' => 3],
            ['category' => 'Total', 'total' => 37, 'male' => 25, 'female' => 12, 'order' => 4],
        ];

        foreach ($staffStrength as $row) {
            $exists = DB::table('staff_strengths')->where('category', $row['category'])->first();

            if ($exists) {
                DB::table('staff_strengths')->where('id', $exists->id)->update([
                    'total' => $row['total'],
                    'male' => $row['male'],
                    'female' => $row['female'],
                    'order' => $row['order'],
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('staff_strengths')->insert([
                    'category' => $row['category'],
                    'total' => $row['total'],
                    'male' => $row['male'],
                    'female' => $row['female'],
                    'order' => $row['order'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('advisory_committees')->where('name', 'Kazi Md. Abul Kalam Azad')->delete();

        DB::table('staff_strengths')->whereIn('category', [
            'Regular',
            'Part-time',
            'Volunteers',
            'Total',
        ])->delete();
    }
};
