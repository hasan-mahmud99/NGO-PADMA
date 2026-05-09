<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // Update About PADMA background text from PDF
        $background = 'Polly Advancement & Disaster Management Association (PADMA) is a development, humanitarian, non-profit, non-government organization (NGO) established in July 1998. It has been implementing integrated development activities in the district of Sunamganj, the northern eastern part of Bangladesh.

The district of Sunamganj is located at the northeastern part of Bangladesh under Sylhet division. It is located on the bank of river the Surma. India bounds the North border, Sylhet district is located in the East, Habiganj & Kishurganj district is on the South and Netrokona district is on the West.

Sunamganj district is one of the low-lying, disaster and poverty prone areas in Bangladesh. Natural disasters like flash flood, heavy rain, sometimes earthquake are a common phenomenon in the district. River and soil erosions are one of the major disasters and natural water flow is disrupted due to siltation of river and canal. Flash flood damages crops just before the harvesting period and it is a normal phenomenon. Different water bodies bound most of the Upazilas, communication is very difficult. In the rainy season, country boat becomes the only mode of transport. During the dry season people have to walk and ride on boat (only main river way) to cross miles of distances. More than half of the year most of the areas go under water during the rainy season.';

        $existing = DB::table('about_us')->first();
        if ($existing) {
            DB::table('about_us')->where('id', $existing->id)->update([
                'description' => $background,
                'updated_at'  => $now,
            ]);
        } else {
            DB::table('about_us')->insert([
                'description' => $background,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // Seed objectives from PDF section 13
        $objectives = [
            ['objective' => 'To mobilize & empower the poor in the rural areas in order to get socio-economic development in the community.', 'order' => 1],
            ['objective' => 'Public resource mobilization.', 'order' => 2],
            ['objective' => 'Awareness and skill development of rural peoples.', 'order' => 3],
            ['objective' => 'Develop awareness on safe water & sanitation.', 'order' => 4],
            ['objective' => 'To drive away the illiteracy from the community through implementing the non-formal adult and child education.', 'order' => 5],
            ['objective' => 'To strengthen the capacity of the community people in institution building and group saving to take collective initiative to alleviate poverty of community people through income and employment generation.', 'order' => 6],
            ['objective' => 'Establishment of own resources to increase income for the sustainability of the Organization.', 'order' => 7],
        ];

        foreach ($objectives as $obj) {
            DB::table('objectives')->insert([
                'objective'  => $obj['objective'],
                'order'      => $obj['order'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('objectives')->truncate();
        DB::table('about_us')->where('id', 1)->update([
            'description' => 'PADMA (Polly Advancement & Disaster Management Association) is a community-focused organization established to support vulnerable communities in disaster-prone and underserved areas of Bangladesh through inclusive development and disaster risk reduction.',
        ]);
    }
};
