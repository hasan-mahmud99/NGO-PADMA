<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Volunteer;
use App\Models\VolunteerApplication;

class VolunteerController extends Controller
{
    // List all volunteer positions
    public function index()
    {
        $data = Volunteer::withCount(['applications as pending_count' => function($query) {
            $query->where('status', 'pending');
        }])->orderBy('id', 'desc')->get();
        return view('admin.volunteers.index', compact('data'));
    }

    // Add new position form
    public function add()
    {
        return view('admin.volunteers.add');
    }

    // Store new position
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'position_name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:open,closed',
        ]);

        Volunteer::create($validatedData);
        return redirect()->back()->with('success', 'Volunteer position created successfully');
    }

    // Edit position
    public function edit($id)
    {
        $data = Volunteer::findOrFail($id);
        return view('admin.volunteers.edit', compact('data'));
    }

    // Update position
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'position_name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:open,closed',
        ]);

        $volunteer = Volunteer::findOrFail($id);
        $volunteer->update($validatedData);
        return redirect()->back()->with('update', 'Volunteer position updated successfully');
    }

    // Delete position
    public function destroy($id)
    {
        Volunteer::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Volunteer position deleted successfully');
    }

    // View applications for a position
    public function viewApplications($id)
    {
        $position = Volunteer::with('applications')->findOrFail($id);
        return view('admin.volunteers.applications', compact('position'));
    }

    // Approve application
    public function approveApplication($id)
    {
        $application = VolunteerApplication::findOrFail($id);
        $application->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Application approved successfully');
    }

    // Reject application
    public function rejectApplication($id)
    {
        $application = VolunteerApplication::findOrFail($id);
        $application->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Application rejected');
    }

    // Delete application
    public function deleteApplication($id)
    {
        VolunteerApplication::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Application deleted successfully');
    }
}
