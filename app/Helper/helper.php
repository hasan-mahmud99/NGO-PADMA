<?php

use Illuminate\Support\Facades\DB;

function application()
{
    $app = null;

    try {
        $app = DB::table('applications')->first();
    } catch (\Throwable $e) {
        $app = null;
    }

    if ($app) {
        return $app;
    }

    return (object) [
        'main_logo' => 'padma-logo.svg',
        'fav_icon' => 'padma-favicon.svg',
        'facebook' => 'https://www.facebook.com/',
        'twitter' => null,
        'instagram' => null,
        'youtube' => null,
    ];
}









