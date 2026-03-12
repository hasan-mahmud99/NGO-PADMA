<?php

use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$sazzad = DB::table('executive_committee')->where('name', 'like', '%Sazzadur Rahman%')->first();
echo "Committee Sazzad: " . json_encode($sazzad) . "\n";

$chief = DB::table('chief_executive_message')->first();
echo "Chief Message: " . json_encode($chief) . "\n";
