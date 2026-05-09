<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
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
        $newsCount = DB::table('latest_news')->count();
        $volunteerCount = DB::table('volunteers')->count();
        $donationCount = Donation::count();
        $donationSum = Donation::sum('amount');
        
        // Pass data for charts
        $chartData = [
            'labels' => ['Projects', 'Programs', 'News', 'Volunteers'],
            'data' => [$projectCount, $programCount, $newsCount, $volunteerCount],
        ];

        return view('admin.home', compact('projectCount', 'programCount', 'newsCount', 'volunteerCount', 'donationCount', 'donationSum', 'chartData'));
    }

    public function showChangePassword()
    {
        return view('admin.change_password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        Auth::user()->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Password updated successfully.');
    }
}
