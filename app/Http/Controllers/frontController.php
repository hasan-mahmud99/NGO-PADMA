<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class frontController extends Controller
{
    private function verifyRecaptchaToken(?string $token, ?string $remoteIp = null): bool
    {
        $secret = config('services.recaptcha.secret_key');

        if (empty($secret) || empty($token)) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(10)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $remoteIp,
            ]);

            return (bool) data_get($response->json(), 'success', false);
        } catch (\Throwable $e) {
            return false;
        }
    }

    // about us
    public function about_us(){
        $about_us = DB::table('about_us')->first();
        if (!$about_us) {
            $about_us = (object) [
                'description' => 'Polly Advancement & Disaster Management Association (PADMA) is a local Bangladeshi NGO based in Birgaon Bazar, South Sunamganj, working in haor communities. Established in 1998, PADMA works mainly on education, disaster management, health, WASH, microcredit and related community development initiatives for flood-prone areas.'
            ];
        }
        return view('frontend.about_us',compact('about_us'));
    }

    // objectives
    public function objectives(){
        $objectives = DB::table('objectives')->orderBy('order', 'asc')->get();
        return view('frontend.objectives', compact('objectives'));
    }

    // Subscribe
    public function subscribe(Request $request){
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|unique:subscribe|max:255',
            'g-recaptcha-response' => 'required',
        ]);

        if (!$this->verifyRecaptchaToken($request->input('g-recaptcha-response'), $request->ip())) {
            return redirect()->back()->withInput()->withErrors([
                'g-recaptcha-response' => 'CAPTCHA verification failed. Please try again.',
            ]);
        }

        $subscribe = array([
            'name' => $request->name,
            'email' => $request->email
        ]);

        DB::table('subscribe')->insert($subscribe);
        return redirect()->back()->with('success','Thanks for Subscribed us!!!!');
    }

    // vision and mission
    public function vision_mission(){
        $mission_vision = DB::table('mission_vision')->first();
        if (!$mission_vision) {
            $mission_vision = (object) [
                'mission' => 'Support haor communities through inclusive education, disaster preparedness and response, health and WASH services, and sustainable livelihood initiatives including microcredit—so families can thrive with dignity.',
                'vision' => 'A resilient, educated and healthy haor region where communities are empowered, safe from disaster risks, and able to build sustainable livelihoods.',
                'values' => 'Integrity, transparency, community participation, inclusion, and accountability.'
            ];
        }
        return view('frontend.mission_vision',compact('mission_vision'));
    }

    // team members
    public function teamMembers(){
        $committee = DB::table('executive_committee')->orderBy('order', 'asc')->get();
        $advisory = DB::table('advisory_committees')->orderBy('order', 'asc')->get();
        $staffStrength = DB::table('staff_strengths')->orderBy('order', 'asc')->get();

        return view('frontend.team_members', compact('committee', 'advisory', 'staffStrength'));
    }

    // origin and legal affilation
    public function origin_affilation(){
        $affilation = DB::table('legal_affilation')->get();
        return view('frontend.origin_affilation',compact('affilation'));
    }

    // executive committee
    public function committee(){
        $committee = DB::table('executive_committee')->orderBy('order', 'asc')->get();
        return view('frontend.exe_committee', compact('committee'));
    }

    // Message form Cheif Executive
    public function cheif_msg(){
        $message = DB::table('chief_executive_message')->first();
        return view('frontend.cheif_message', compact('message'));
    }

    // Partner and Donor
    public function partner(){
        $partners = DB::table('partners')->get();
        return view('frontend.partner',compact('partners'));
    }

    // impact
    public function impact(){
        $impact = DB::table('impact')->orderBy('order', 'asc')->get();
        return view('frontend.impact', compact('impact'));
    }

    // Key Focus Area
    public function key_focus(){
        $focus_areas = collect();

        try {
            $focus_areas = DB::table('focus_areas')
                ->where('is_active', 1)
                ->orderBy('order', 'asc')
                ->orderBy('id', 'asc')
                ->get();
        } catch (\Throwable $e) {
            // If migration isn't run yet, fall back to defaults.
        }

        if ($focus_areas->isEmpty()) {
            $focus_areas = collect([
                (object)[
                    'title' => 'Education',
                    'description' => 'PADMA supports learning opportunities in haor communities, including non-formal primary education and related community education initiatives. PADMA is listed in the CAMPE NGO education directory under NGO code 609027052.',
                    'icon_class' => null,
                    'icon_path' => null,
                    'image_path' => null,
                    'default_image' => 'img/key_area/power.png',
                ],
                (object)[
                    'title' => 'Disaster Management',
                    'description' => 'Haor areas are flood-prone. PADMA works on disaster preparedness, emergency relief and rehabilitation, and community resilience to reduce risks and protect lives and livelihoods during flash floods and other crises.',
                    'icon_class' => null,
                    'icon_path' => null,
                    'image_path' => null,
                    'default_image' => 'img/key_area/women.png',
                ],
                (object)[
                    'title' => 'Health & Nutrition',
                    'description' => 'PADMA works on health and nutrition interventions and community awareness to improve well-being for families living in remote haor communities.',
                    'icon_class' => null,
                    'icon_path' => null,
                    'image_path' => null,
                    'default_image' => 'img/key_area/livelihood.png',
                ],
                (object)[
                    'title' => 'WASH',
                    'description' => 'PADMA supports safe water, sanitation and hygiene (WASH) activities, including awareness and community-level improvements to reduce water-borne risks.',
                    'icon_class' => null,
                    'icon_path' => null,
                    'image_path' => null,
                    'default_image' => 'img/key_area/social.png',
                ],
            ]);
        }

        return view('frontend.key_focus', compact('focus_areas'));
    }

    // Project Archieve
    public function proj_archieve(){
        $project = DB::table('projects')->get();
        return view('frontend.project_archieve',compact('project'));
    }

    // Project Archieve Detail View
    public function proj_archieve_view($id){
        $project = DB::table('projects')->where('id', $id)->first();
        if (!$project) abort(404);
        return view('frontend.archive_project_view', compact('project'));
    }

    // Ongoing Project
    public function ongoing_project(){
        $project = DB::table('ongoing_project')->paginate(15);
        return view('frontend.ongoing_project',compact('project'));
    }

    //__ongoing Project view__//
    public function project_view($id){
        $project = DB::table('ongoing_project')->where('id',$id)->first();
        $program = null;
        $relatedProjects = collect();

        if ($project && !empty($project->program_id)) {
            $program = DB::table('programs')->where('id', $project->program_id)->first();
            $relatedProjects = DB::table('ongoing_project')
                ->where('program_id', $project->program_id)
                ->where('id', '!=', $project->id)
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();
        }

        return view('frontend.project_view', compact('project', 'program', 'relatedProjects'));
    }

    //__Latest News All__//
    public function news_all(){
        $news = DB::table('latest_news')->paginate(15);
        return view('frontend.news_all',compact('news'));
    }

    // Youtube
    public function youtube(){
        return view('frontend.youtube');
    }

    // Programs
    public function programs(){
        $programs = DB::table('programs')->orderBy('id', 'desc')->get();
        return view('frontend.programs', compact('programs'));
    }

    // Program View
    public function programsView($id){
        $program = DB::table('programs')->where('id', $id)->first();
        
        if (!$program) {
            return redirect()->route('programs.all')->with('error', 'Program not found.');
        }

        $projects = DB::table('ongoing_project')
            ->where('program_id', $program->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.featured_prog_view', compact('program', 'projects'));
    }

    // Stories
    public function stories(){
        $stories = DB::table('stories')->orderBy('id', 'desc')->get();
        return view('frontend.stories', compact('stories'));
    }

    // Story View
    public function storiesView($id){
        $story = DB::table('stories')->where('id', $id)->first();
        return view('frontend.story_view', compact('story'));
    }

    //__Latest News view__//
    public function news_view($id){
        $news = DB::table('latest_news')->where('id',$id)->first();
        return view('frontend.news_view',compact('news'));
    }

    // Events Calender
    public function calender(){
        return view('frontend.calender');
    }

    // Strategic Plan
    public function strategic_plan(){
        $strategicPlans = DB::table('strategic_plans')->orderBy('created_at', 'desc')->get();
        return view('frontend.strategic_plan', compact('strategicPlans'));
    }

    // Policy Guideline
    public function policy_guideline(){
        $policy = DB::table('policy_guideline')->get();
        return view('frontend.policy_guideline',compact('policy'));
    }

    // Publication
    public function publication(){
        $publications = DB::table('publications')->orderBy('created_at', 'desc')->get();
        return view('frontend.publication', compact('publications'));
    }

    // Get Involved
    public function career(){
        $career = DB::table('invoked')->get();
        return view('frontend.career',compact('career'));
    }

    // Volunteer Opportunities
    public function volOpportunities(){
        $volunteers = DB::table('volunteers')->orderBy('id', 'desc')->get();
        return view('frontend.volunteer_opportunities', compact('volunteers'));
    }
    // Submit Volunteer Application
    public function submitVolunteerApplication(Request $request, $id){
        $validatedData = $request->validate([
            'applicant_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $data = [
            'volunteer_id' => $id,
            'applicant_name' => $request->applicant_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::table('volunteer_applications')->insert($data);
        return redirect()->back()->with('success', 'Your application has been submitted successfully!');
    }
    // Donate
    public function donate(){
        $paymentMethods = \App\Models\PaymentMethod::active()->get();
        return view('frontend.donate', compact('paymentMethods'));
    }

    // Donation Submit
    public function donationSubmit(Request $request){
        $validatedData = $request->validate([
            'donor_name' => 'required|string|max:255',
            'donor_phone' => 'required|string|max:20',
            'transaction_id' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        \App\Models\Donation::create([
            'donor_name' => $request->donor_name,
            'donor_phone' => $request->donor_phone,
            'transaction_id' => $request->transaction_id,
            'amount' => $request->amount,
            'payment_method_id' => $request->payment_method_id,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Thank you for your donation! We will verify it soon.');
    }

    // Fundraising
    public function fundraising(){
        return view('frontend.fundraising');
    }

    // Corporate Partnership
    public function corporate(){
        return view('frontend.corporate_partner');
    }

    // Get Contact
    public function contact(){
        $head_office = DB::table('contacts')->where('type', 'head_office')->where('status', 'active')->first();
        $branches = DB::table('contacts')->where('type', 'branch')->where('status', 'active')->get();
        $persons = DB::table('contacts')->where('type', 'person')->where('status', 'active')->get();
        return view('frontend.contact', compact('head_office', 'branches', 'persons'));
    }

    // Message Store
    public function messageStore(Request $request){
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'subject' => 'required',
            'message' => 'required',
            'g-recaptcha-response' => 'required',
        ]);

        if (!$this->verifyRecaptchaToken($request->input('g-recaptcha-response'), $request->ip())) {
            return redirect()->back()->withInput()->withErrors([
                'g-recaptcha-response' => 'CAPTCHA verification failed. Please try again.',
            ]);
        }

        $message = array([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message
        ]);

        DB::table('messages')->insert($message);
        return redirect()->back()->with('success','Successfully Submitted Your Message.');
    }

    //__All Photos
    public function all_photos(){
        $photos = [];
        
        // Get all news with images
        $news = DB::table('latest_news')->orderBy('created_at', 'desc')->get();
        foreach($news as $newsItem) {
            // Add main image
            $photos[] = [
                'image' => $newsItem->image,
                'title' => $newsItem->title,
                'type' => 'news',
                'created_at' => $newsItem->created_at
            ];
            
            // Add additional images if any
            if($newsItem->images) {
                $additionalImages = json_decode($newsItem->images, true);
                if(is_array($additionalImages)) {
                    foreach($additionalImages as $img) {
                        $photos[] = [
                            'image' => $img,
                            'title' => $newsItem->title,
                            'type' => 'news',
                            'created_at' => $newsItem->created_at
                        ];
                    }
                }
            }
        }
        
        // Get all projects with images
        $projects = DB::table('ongoing_project')->orderBy('created_at', 'desc')->get();
        foreach($projects as $project) {
            // Add main image
            $photos[] = [
                'image' => $project->image,
                'title' => $project->title,
                'type' => 'project',
                'created_at' => $project->created_at
            ];
            
            // Add additional images if any
            if($project->images) {
                $additionalImages = json_decode($project->images, true);
                if(is_array($additionalImages)) {
                    foreach($additionalImages as $img) {
                        $photos[] = [
                            'image' => $img,
                            'title' => $project->title,
                            'type' => 'project',
                            'created_at' => $project->created_at
                        ];
                    }
                }
            }
        }
        
        // Sort by created_at (newest first)
        usort($photos, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        // Paginate manually
        $perPage = 30;
        $currentPage = request()->get('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        
        $photosCollection = collect($photos);
        $paginatedPhotos = new \Illuminate\Pagination\LengthAwarePaginator(
            $photosCollection->slice($offset, $perPage)->values(),
            $photosCollection->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        
        return view('frontend.photos_all', ['photos' => $paginatedPhotos]);
    }

    // FAQ
    public function faq(){
        $faqs = DB::table('faq')->orderBy('order', 'asc')->get();
        return view('frontend.faq', compact('faqs'));
    }
}
