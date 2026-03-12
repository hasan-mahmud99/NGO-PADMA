<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Donation;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $projectCount = DB::table('ongoing_project')->count() + DB::table('projects')->count();
        $programCount = DB::table('programs')->count();
        $teamCount = DB::table('team_members')->count();
        $newsCount = DB::table('latest_news')->count();
        $volunteerCount = DB::table('volunteers')->count();
        $donationCount = Donation::count();
        $donationSum = Donation::sum('amount');
        
        // Pass data for charts
        $chartData = [
            'labels' => ['Projects', 'Programs', 'Team Members', 'News', 'Volunteers'],
            'data' => [$projectCount, $programCount, $teamCount, $newsCount, $volunteerCount],
        ];

        return view('admin.home', compact('projectCount', 'programCount', 'teamCount', 'newsCount', 'volunteerCount', 'donationCount', 'donationSum', 'chartData'));
    }
}
