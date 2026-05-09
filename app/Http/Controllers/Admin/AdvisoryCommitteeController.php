<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdvisoryCommitteeController extends Controller
{
    public function add()
    {
        return view('admin.advisory_committee.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:500',
            'photo' => 'nullable|mimes:jpeg,png,jpg,gif|max:5120',
            'order' => 'nullable|integer|min:0',
        ]);

        $imageName = null;
        if ($image = $request->file('photo')) {
            $imageName = rand(1000000, 9999999) . 'advisory.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/advisory_committee'), $imageName);
        }

        DB::table('advisory_committees')->insert([
            'name' => $request->name,
            'designation' => $request->designation,
            'organization' => $request->organization,
            'photo' => $imageName,
            'order' => $request->order ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Advisory member added successfully');
    }

    public function index()
    {
        $data = DB::table('advisory_committees')->orderBy('order', 'asc')->get();
        return view('admin.advisory_committee.index', compact('data'));
    }

    public function edit($id)
    {
        $member = DB::table('advisory_committees')->where('id', $id)->first();
        return view('admin.advisory_committee.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:500',
            'photo' => 'nullable|mimes:jpeg,png,jpg,gif|max:5120',
            'order' => 'nullable|integer|min:0',
        ]);

        $existing = DB::table('advisory_committees')->where('id', $id)->first();
        $imageName = $existing->photo;

        if ($image = $request->file('photo')) {
            if ($imageName && file_exists(public_path('images/advisory_committee/' . $imageName))) {
                @unlink(public_path('images/advisory_committee/' . $imageName));
            }
            $imageName = rand(1000000, 9999999) . 'advisory.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/advisory_committee'), $imageName);
        }

        DB::table('advisory_committees')->where('id', $id)->update([
            'name' => $request->name,
            'designation' => $request->designation,
            'organization' => $request->organization,
            'photo' => $imageName,
            'order' => $request->order ?? 0,
            'updated_at' => now(),
        ]);

        return redirect()->route('advisory.index')->with('success', 'Advisory member updated successfully');
    }

    public function destroy($id)
    {
        $existing = DB::table('advisory_committees')->where('id', $id)->first();

        if ($existing && $existing->photo && file_exists(public_path('images/advisory_committee/' . $existing->photo))) {
            @unlink(public_path('images/advisory_committee/' . $existing->photo));
        }

        DB::table('advisory_committees')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Advisory member deleted successfully');
    }
}
