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

function favicon_url(?string $fileName = null)
{
    $faviconFile = $fileName ?: (application()->fav_icon ?? null);

    $candidates = [];

    if (!empty($faviconFile)) {
        $candidates[] = [
            'path' => public_path($faviconFile),
            'url' => asset($faviconFile),
        ];
        $candidates[] = [
            'path' => public_path('images/application/' . $faviconFile),
            'url' => asset('images/application/' . $faviconFile),
        ];
    }

    foreach (['favicond.ico', 'favicond.png', 'favicond.jpg', 'favicond.jpeg', 'favicon.ico'] as $fallbackFile) {
        $candidates[] = [
            'path' => public_path($fallbackFile),
            'url' => asset($fallbackFile),
        ];
    }

    foreach ($candidates as $candidate) {
        if (file_exists($candidate['path'])) {
            return url('/favicon.ico');
        }
    }

    return asset('favicon.ico');
}

function favicon_version(?string $fileName = null)
{
    $faviconFile = $fileName ?: (application()->fav_icon ?? null);

    $candidates = [];

    if (!empty($faviconFile)) {
        $candidates[] = public_path($faviconFile);
        $candidates[] = public_path('images/application/' . $faviconFile);
    }

    foreach (['favicond.ico', 'favicond.png', 'favicond.jpg', 'favicond.jpeg', 'favicon.ico'] as $fallbackFile) {
        $candidates[] = public_path($fallbackFile);
    }

    foreach ($candidates as $path) {
        if (file_exists($path)) {
            return filemtime($path) ?: time();
        }
    }

    return time();
}

function footer_contact()
{
    $contact = null;

    try {
        $contact = DB::table('contacts')
            ->where('type', 'head_office')
            ->where('status', 'active')
            ->orderByDesc('id')
            ->first();
    } catch (\Throwable $e) {
        $contact = null;
    }

    if ($contact) {
        return $contact;
    }

    return (object) [
        'address' => 'Birgaon Bazar, P.O: Birgaon Bazar-3001, P.S: Shantiganj, District: Sunamganj, Bangladesh',
        'mobile' => '01712-330109',
        'email' => 'sazzadpadma@gmail.com',
    ];
}









