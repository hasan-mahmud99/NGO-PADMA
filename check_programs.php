<?php

use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$programs = DB::table('programs')->get();

foreach ($programs as $p) {
    echo "ID: " . $p->id . " - Title: " . $p->title . "\n";
}
