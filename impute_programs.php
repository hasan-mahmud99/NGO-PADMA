<?php

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$programs = [
    [
        'title' => 'Non-Formal Primary Education',
        'description' => 'Providing access to quality primary education for dropout and non-enrolled children in remote haor areas. We operate floating schools and community learning centers to ensure no child is left behind. The program includes free study materials, teacher training, and parent engagement activities to support continuous learning.',
        'image' => null,
        'start_date' => Carbon::now()->subMonths(12),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Disaster Risk Reduction',
        'description' => 'Building community resilience against flash floods and natural disasters common in the Sunamganj region. We conduct awareness workshops, form local disaster management committees, and construct flood shelters. The program also provides early warning systems and emergency response training to minimize loss of life and property.',
        'image' => null,
        'start_date' => Carbon::now()->subMonths(24),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Women Empowerment & Livelihood',
        'description' => 'Empowering marginalized women through skills development, micro-entrepreneurship, and leadership training. We facilitate self-help groups (SHGs) where women save money, access credit, and start small businesses like poultry farming, handicraft production, and vegetable gardening to achieve financial independence.',
        'image' => null,
        'start_date' => Carbon::now()->subMonths(36),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Community Health & Nutrition',
        'description' => 'Improving the health status of mothers and children in hard-to-reach areas. Our mobile medical teams provide antenatal and postnatal care, immunization, and nutritional supplements. We also conduct health camps and awareness sessions on hygiene, family planning, and disease prevention.',
        'image' => null,
        'start_date' => Carbon::now()->subMonths(18),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'WASH (Water, Sanitation & Hygiene)',
        'description' => 'Ensuring access to safe drinking water and improved sanitation facilities. We install tube wells, construct sanitary latrines, and promote hygiene practices like handwashing. This program significantly reduces the prevalence of waterborne diseases and improves overall community health.',
        'image' => null,
        'start_date' => Carbon::now()->subMonths(8),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Sustainable Agriculture',
        'description' => 'Promoting climate-resilient agricultural practices among haor farmers. We introduce floating vegetable gardens, high-yield crop varieties, and eco-friendly farming techniques. The program aims to enhance food security and increase income for farming households affected by seasonal flooding.',
        'image' => null,
        'start_date' => Carbon::now()->subMonths(10),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Youth Skills Development',
        'description' => 'Equipping unemployed youth with vocational skills to enhance their employability. Training courses include computer literacy, mobile servicing, electrical wiring, and tailoring. We also provide career counseling and job placement support to help young people secure sustainable livelihoods.',
        'image' => null,
        'start_date' => Carbon::now()->subMonths(6),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Legal Aid & Human Rights',
        'description' => 'Protecting the rights of the poor and vulnerable through legal assistance and advocacy. We provide free legal aid, conduct human rights awareness campaigns, and mediate local disputes. The program focuses on preventing dowry, early marriage, and domestic violence while promoting justice and equality.',
        'image' => null,
        'start_date' => Carbon::now()->subMonths(15),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
];

echo "Truncating programs table...\n";
DB::table('programs')->truncate();

echo "Inserting News Programs...\n";

foreach ($programs as $program) {
    DB::table('programs')->insert($program);
    echo "Inserted: " . $program['title'] . "\n";
}

echo "Done!\n";
