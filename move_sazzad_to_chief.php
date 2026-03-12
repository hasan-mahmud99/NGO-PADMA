<?php

use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$sazzad = DB::table('executive_committee')->where('name', 'like', '%Sazzadur Rahman%')->first();

if ($sazzad) {
    // Check if message already exists
    $existing = DB::table('chief_executive_message')->first();
    
    if (!$existing) {
        DB::table('chief_executive_message')->insert([
            'name' => $sazzad->name,
            'designation' => $sazzad->designation,
            'photo' => $sazzad->photo,
            'title' => 'Message from the Executive Director',
            'message' => 'I am honored to welcome you to PADMA. Our journey has been one of resilience and commitment to the communities of the haor region. We believe in the power of collective action and the potential of every individual to contribute to a sustainable future. Together, we can overcome challenges and build a society where everyone has the opportunity to thrive.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        echo "Inserted Sazzadur Rahman into chief_executive_message.\n";
    } else {
        echo "Chief Executive Message already exists.\n";
    }

    // Optionally remove from executive_committee to avoid duplication on the right side
    // The user said "in executive commite. only one entry is present... So his information should be shown in the left portion." 
    // This implies he should NOT be in the committee list (right side) if he is on the left.
    DB::table('executive_committee')->where('id', $sazzad->id)->delete();
    echo "Removed Sazzadur Rahman from executive_committee table.\n";
} else {
    echo "Sazzadur Rahman not found in executive_committee table.\n";
}
