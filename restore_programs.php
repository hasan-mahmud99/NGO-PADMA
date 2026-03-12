<?php

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$programs = [
    [
        'title' => 'Education Programme',
        'description' => 'Our Education Programme is dedicated to providing quality education to children in remote and underserved haor areas. We operate non-formal primary schools and early childhood development centers to ensure that every child, regardless of their background, has access to learning. The program focuses on reducing dropout rates, promoting girl child education, and engaging parents and communities in the educational process to create a supportive environment for lifelong learning.',
        'image' => 'Education.jpg',
        'start_date' => Carbon::now()->subYears(2),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Women and Child Development Programme',
        'description' => 'This program aims to empower women and protect the rights of children. We provide training on leadership, legal rights, and gender equality to women, enabling them to participate in decision-making processes. For children, we focus on protection from abuse, child labor, and early marriage, while ensuring their access to health, education, and recreational activities for holistic development.',
        'image' => 'Women.jpg',
        'start_date' => Carbon::now()->subYears(3),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Income Generation and Employment Programme',
        'description' => 'We work to alleviate poverty by creating sustainable income-generating opportunities for ultra-poor families. Through skills development, asset transfer, and access to financial services, we help beneficiaries start small businesses such as poultry rearing, handicraft production, and small-scale trading. This program empowers individuals to become self-reliant and improve their standard of living.',
        'image' => 'Income_Generation.jpg',
        'start_date' => Carbon::now()->subYears(4),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Food Security Programme',
        'description' => 'Ideally suited for the haor region, this program addresses food insecurity by promoting climate-resilient agriculture. We train farmers on modern cultivation techniques, provide high-quality seeds, and support homestead gardening. The goal is to increase crop yields, diversify diets, and ensure that families have access to nutritious food throughout the year, even during the monsoon season.',
        'image' => 'Food.jpg',
        'start_date' => Carbon::now()->subYears(2),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Emergency Relief and Rehabilitation Programme',
        'description' => 'In times of crisis, PADMA stands with the affected communities. This program ensures rapid response to natural disasters like floods and storms by providing emergency food, clean water, and shelter. Beyond immediate relief, we support long-term rehabilitation by helping families rebuild their homes, restore their livelihoods, and recover from the trauma of disaster.',
        'image' => 'Emergency.jpg', // Reusing Emergency image
        'start_date' => Carbon::now()->subYears(5),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Disaster Management Programme',
        'description' => 'Living in a disaster-prone area requires preparedness. Our Disaster Management Programme focuses on building community resilience. We form and train implementation committees, conduct risk assessments, and establish early warning systems. We also construct flood shelters and raised mounds to protect lives and assets during the flood season.',
        'image' => 'Emergency.jpg', // Reusing Emergency image
        'start_date' => Carbon::now()->subYears(5),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Water and Sanitation Programme',
        'description' => 'Access to safe water and sanitation is a fundamental human right. We install deep tube wells and sanitary latrines in hard-to-reach areas to prevent waterborne diseases. The program also emphasizes hygiene promotion, educating communities on handwashing and safe water handling practices to improve overall public health.',
        'image' => 'Water.jpg',
        'start_date' => Carbon::now()->subYears(3),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Technical and Skills Development Programme',
        'description' => 'To tackle unemployment, we offer technical and vocational training to youth and adults. Courses include computer operation, mobile servicing, electrical house wiring, and tailoring. By equipping participants with market-relevant skills, we enhance their employability and encourage entrepreneurship.',
        'image' => 'Technical.jpg',
        'start_date' => Carbon::now()->subYears(2),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
    [
        'title' => 'Health and Nutrition Programme',
        'description' => 'Our Health and Nutrition Programme targets the most vulnerable populations, especially mothers and children. We provide antenatal and postnatal care, immunization support, and nutritional counseling. Mobile health camps extend our reach to remote villages, ensuring that essential healthcare services are available to those who need them most.',
        'image' => 'Health.jpg',
        'start_date' => Carbon::now()->subYears(4),
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ],
];

echo "Truncating programs table...\n";
DB::table('programs')->truncate();

echo "Restoring Programs...\n";

foreach ($programs as $program) {
    DB::table('programs')->insert($program);
    echo "Inserted: " . $program['title'] . "\n";
}

echo "Done!\n";
