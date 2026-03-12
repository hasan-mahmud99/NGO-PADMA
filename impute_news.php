<?php

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$news_items = [
    [
        'title' => 'Emergency Flood Relief Distribution in Sunamganj',
        'description' => 'PADMA team has distributed emergency food and hygiene packs to 500 families affected by the recent flash floods in South Sunamganj. Our rapid response team is working around the clock to ensure clean water and essential supplies reach the most vulnerable communities in the haor region.',
        'image' => null, // Or a placeholder filename if available
        'created_at' => Carbon::now()->subDays(2),
        'updated_at' => Carbon::now()->subDays(2),
    ],
    [
        'title' => 'New Educational Center Opened for Haor Children',
        'description' => 'A new learning center has been inaugurated today to support children who cannot access regular schools during the monsoon season. This boat-school initiative ensures that education continues even when roads are submerged. We are committed to leaving no child behind.',
        'image' => null,
        'created_at' => Carbon::now()->subDays(5),
        'updated_at' => Carbon::now()->subDays(5),
    ],
    [
        'title' => 'Health Advice Camp for Women and Children',
        'description' => 'Our health team conducted a free medical camp providing check-ups and medicines to over 200 women and children. The focus was on maternal health, nutrition, and water-borne diseases common in the area. Thanks to our volunteer doctors for their dedication.',
        'image' => null,
        'created_at' => Carbon::now()->subDays(10),
        'updated_at' => Carbon::now()->subDays(10),
    ],
    [
        'title' => 'Sustainable Livelihood Training Workshop',
        'description' => 'Local farmers participated in a 3-day workshop on sustainable agricultural practices and floating vegetable gardening. This training aims to improve food security and income generation for families living in the haor wetlands, adapting to climate change challenges.',
        'image' => null,
        'created_at' => Carbon::now()->subDays(15),
        'updated_at' => Carbon::now()->subDays(15),
    ],
    [
        'title' => 'Annual General Meeting held at PADMA HQ',
        'description' => 'The Annual General Meeting of PADMA was held successfully, reviewing the past year\'s achievements and setting strategic goals for the future. Stakeholders, partners, and community leaders joined us to discuss the way forward for inclusive development in the region.',
        'image' => null,
        'created_at' => Carbon::now()->subDays(20),
        'updated_at' => Carbon::now()->subDays(20),
    ],
];

echo "Inserting News Items...\n";

foreach ($news_items as $news) {
    DB::table('latest_news')->insert($news);
    echo "Inserted: " . $news['title'] . "\n";
}

echo "Done!\n";
