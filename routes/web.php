<?php

use App\Http\Controllers\frontController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

require __DIR__.'/admin.php';

Route::get('/favicon.ico', function () {
    $application = DB::table('applications')->first();
    $candidates = [];

    if (!empty($application?->fav_icon)) {
        $candidates[] = public_path($application->fav_icon);
        $candidates[] = public_path('images/application/' . $application->fav_icon);
    }

    foreach (['favicond.ico', 'favicond.png', 'favicond.jpg', 'favicond.jpeg', 'favicon.ico'] as $fallbackFile) {
        $candidates[] = public_path($fallbackFile);
    }

    foreach ($candidates as $candidatePath) {
        if (file_exists($candidatePath)) {
            return response()->file($candidatePath, [
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }
    }

    abort(404);
});

/*
|--------------------------------------------------------------------------
| Clints Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $slider = DB::table('slider')->take(5)->get();
    $project = DB::table('ongoing_project')->orderBy('created_at', 'desc')->get();
    $news = DB::table('latest_news')->orderBy('created_at', 'desc')->get();
    
    // Aggregate gallery images from news and projects
    $gallery = [];
    
    // Get images from news
    $newsItems = DB::table('latest_news')->orderBy('created_at', 'desc')->limit(10)->get();
    foreach($newsItems as $newsItem) {
        $gallery[] = [
            'image' => $newsItem->image,
            'title' => $newsItem->title,
            'type' => 'news'
        ];
        if($newsItem->images) {
            $additionalImages = json_decode($newsItem->images, true);
            if(is_array($additionalImages)) {
                foreach($additionalImages as $img) {
                    $gallery[] = [
                        'image' => $img,
                        'title' => $newsItem->title,
                        'type' => 'news'
                    ];
                }
            }
        }
    }
    
    // Get images from projects
    $projectItems = DB::table('ongoing_project')->orderBy('created_at', 'desc')->limit(10)->get();
    foreach($projectItems as $projectItem) {
        $gallery[] = [
            'image' => $projectItem->image,
            'title' => $projectItem->title,
            'type' => 'project'
        ];
        if($projectItem->images) {
            $additionalImages = json_decode($projectItem->images, true);
            if(is_array($additionalImages)) {
                foreach($additionalImages as $img) {
                    $gallery[] = [
                        'image' => $img,
                        'title' => $projectItem->title,
                        'type' => 'project'
                    ];
                }
            }
        }
    }
    
    // Shuffle and take 6
    shuffle($gallery);
    $gallery = array_slice($gallery, 0, 6);
    
    $application = DB::table('applications')->get()->first();
    $programs = DB::table('programs')->orderBy('created_at', 'desc')->take(8)->get();
    $mission_vision = DB::table('mission_vision')->first();
    $impact = DB::table('impact')->orderBy('order', 'asc')->get();
    $staff_total = (int) (DB::table('staff_strengths')->where('category', 'Total')->value('total') ?? 37);
    $years_experience = now()->year - 1998;
    $chief_msg = DB::table('chief_executive_message')->first();
    $team_members = DB::table('team_members')->orderBy('order', 'asc')->take(8)->get();
    $about_us = DB::table('about_us')->first();
    $stories = DB::table('stories')->orderBy('created_at', 'desc')->take(6)->get();
    $partners = DB::table('partners')->get();

    return view('home', compact('slider', 'project', 'news', 'gallery', 'application', 'programs', 'mission_vision', 'impact', 'chief_msg', 'team_members', 'about_us', 'stories', 'partners', 'staff_total', 'years_experience'));
});

Route::post('user/subscribe', [frontController::class, 'subscribe'])->name('user.subscribe');

// About us
Route::get('about/us', [frontController::class, 'about_us'])->name('about.us');
Route::get('about/objectives', [frontController::class, 'objectives'])->name('about.objectives');
Route::get('mission/vision', [frontController::class, 'vision_mission'])->name('vision.mission');
Route::get('about/us/team/members', [frontController::class, 'teamMembers'])->name('team.members');
Route::get('origin/affilation', [frontController::class, 'origin_affilation'])->name('origin_affilation');
Route::get('committee', [frontController::class, 'committee'])->name('executive.committee');
Route::get('cheif/message', [frontController::class, 'cheif_msg'])->name('cheif.message');
Route::get('partner/donor', [frontController::class, 'partner'])->name('partner.donor');
Route::get('about/impact', [frontController::class, 'impact'])->name('about.impact');

// Programs
Route::get('key/focus', [frontController::class, 'key_focus'])->name('key.focus.area');
Route::get('project/archieve', [frontController::class, 'proj_archieve'])->name('project.archieve');
Route::get('project/archieve/{id}', [frontController::class, 'proj_archieve_view'])->name('project.archieve.view');
Route::get('ongoing/project', [frontController::class, 'ongoing_project'])->name('ongoing.project');
Route::get('ongoing/project/view/{id}', [frontController::class, 'project_view'])->name('ongoing.project.view');
Route::get('latest/news/view/{id}', [frontController::class, 'news_view'])->name('latest.news.view');
Route::get('latest/news/all', [frontController::class, 'news_all'])->name('latest.news.all');
Route::get('youtube/video', [frontController::class, 'youtube'])->name('youtube.video');
Route::get('programs', [frontController::class, 'programs'])->name('programs.all');
Route::get('programs/view/{id}', [frontController::class, 'programsView'])->name('programs.view');
Route::get('success/stories', [frontController::class, 'stories'])->name('success.stories');
Route::get('success/stories/view/{id}', [frontController::class, 'storiesView'])->name('success.stories.view');
Route::get('events/calender', [frontController::class, 'calender'])->name('events.calender');

// Stay Informed
Route::get('strategic/plan', [frontController::class, 'strategic_plan'])->name('strategic.plan');
Route::get('policy/guideline', [frontController::class, 'policy_guideline'])->name('policy.guideline');
Route::get('publication', [frontController::class, 'publication'])->name('publication');

// Involved
Route::get('get_invoked/career', [frontController::class, 'career'])->name('invoked.career');
Route::get('volunteer/opportunities', [frontController::class, 'volOpportunities'])->name('volunterr.opportunities');
Route::post('volunteer/apply/{id}', [frontController::class, 'submitVolunteerApplication'])->name('volunteer.apply');
Route::get('donate', [frontController::class, 'donate'])->name('donate');
Route::post('donation/submit', [frontController::class, 'donationSubmit'])->name('donation.submit');
Route::get('fundraising', [frontController::class, 'fundraising'])->name('fundraising');
Route::get('corporate/partnership', [frontController::class, 'corporate'])->name('corporate.partnership');
Route::get('contact', [frontController::class, 'contact'])->name('contact');
Route::post('message/store', [frontController::class, 'messageStore'])->name('message.store');

// __Gallery
Route::get('gallery/all', [frontController::class, 'all_photos'])->name('photo.all');

// FAQ
Route::get('faq',[frontController::class, 'faq'])->name('faq');
Route::get('/seed-fix', function () {
    // Seed Team Members
    DB::table('team_members')->truncate();
    DB::table('team_members')->insert([
        [
            'name' => 'Mr. Sazzadur Rahman',
            'designation' => 'Executive Director',
            'photo' => null, 
            'department' => 'Chief Executive',
            'bio' => 'Chief Executive of the Organization. Total Organizational Budget: Tk.5000000.00',
            'order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Mr. Gulam Isdani',
            'designation' => 'Head of the Education Programme',
            'photo' => null,
            'department' => 'Education Programme',
            'bio' => 'Head of the Education Programme. Responsible for overseeing educational initiatives.',
            'order' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    // Seed Programs
    DB::table('programs')->truncate();
    DB::table('programs')->insert([
        [
            'title' => 'Education Programme',
            'description' => 'Funding Source: BRAC. Current Years Budget: Tk. 500,000.00. Area Coverage: Upazila: 1, District: 1, Division: 1 (Howar area). <br/>
            Ongoing Educational Programme: Non-Formal Primary Education (NFPE) - 48 months duration, 5 centers, 150 learners (100 Female, 50 Male). <br/>
            Technical Skills Development: Computer Training (3 months duration, 10 learners, course fee 3000).',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Health and Nutrition Programme',
            'description' => 'Targeting community health and nutrition improvement.',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Water and Sanitation Programme',
            'description' => 'Improving WaSH facilities in target areas.',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
         [
            'title' => 'Family Planning Programme',
            'description' => 'Promoting family planning and reproductive health.',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Disaster Management Programme',
            'description' => 'Preparedness and response to natural disasters.',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Income Generation and Employment Programme',
            'description' => 'Facilitating income-generating activities and employment opportunities.',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Micro Credit Programme',
            'description' => 'Providing micro-credit support for livelihood improvement.',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Emergency Relief and Rehabilitation Programme',
            'description' => 'Providing emergency relief and rehabilitation support.',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Food Security Programme',
            'description' => 'Ensuring food security for vulnerable communities.',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Women and Child Development Programme',
            'description' => 'Empowering women and ensuring child welfare.',
            'image' => null,
            'start_date' => now(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    $educationProgramId = DB::table('programs')
        ->where('title', 'Education Programme')
        ->value('id');

    // Seed Ongoing Project
    DB::table('ongoing_project')->truncate();
    DB::table('ongoing_project')->insert([
        'program_id' => $educationProgramId,
        'title' => 'Non-Formal Primary Education (NFPE)',
        'description' => 'Ongoing Educational Programme: Non-Formal Primary Education (NFPE) - 48 months duration, 5 centers, 150 learners (100 Female, 50 Male). Supported by BRAC and NCTB.',
        'image' => 'default_project.jpg', 
    ]);

    DB::table('ongoing_project')->insert([
        'program_id' => $educationProgramId,
        'title' => 'Computer Skills Training',
        'description' => 'Technical and Skills Development Education. 3 months duration. 10 learners (6 Male, 4 Female). Course Fee: 3000.',
        'image' => 'default_project.jpg',
    ]);

    return 'Seeding Completed Successfully! You can now browse the admin panel again.';
});

// One-time helper: link existing demo projects to a program (no truncation)
Route::get('/fix-project-program', function () {
    $educationProgramId = DB::table('programs')
        ->where('title', 'Education Programme')
        ->value('id');

    if (!$educationProgramId) {
        return 'Education Programme not found in programs table.';
    }

    $demoTitles = [
        'Non-Formal Primary Education (NFPE)',
        'Computer Skills Training',
    ];

    $updated = DB::table('ongoing_project')
        ->whereIn('title', $demoTitles)
        ->update(['program_id' => $educationProgramId]);

    return "Updated {$updated} project(s) with program_id={$educationProgramId}.";
});

// One-time: seed partners & donors (logos pre-downloaded to public/images/partner/)
Route::get('/seed-partners', function () {
    $partners = [
        ['name' => 'CDD - Centre for Disability in Development', 'image' => 'cdd.png'],
        ['name' => 'BRAC',                                        'image' => 'brac.png'],
        ['name' => 'Save the Children',                           'image' => 'savechildren.png'],
        ['name' => 'Caritas Bangladesh',                          'image' => 'caritas.png'],
        ['name' => 'UNICEF Bangladesh',                           'image' => null],
        ['name' => 'UNDP Bangladesh',                             'image' => null],
        ['name' => 'ActionAid Bangladesh',                        'image' => null],
        ['name' => 'CAMPE',                                       'image' => null],
        ['name' => 'Social Welfare Department, Bangladesh',       'image' => null],
    ];
    DB::table('partners')->truncate();
    $now = now();
    DB::table('partners')->insert(array_map(function ($p) use ($now) {
        return array_merge($p, ['created_at' => $now, 'updated_at' => $now]);
    }, $partners));
    return 'Seeded ' . count($partners) . ' partner(s). Visit /partner/donor to view.';
});
