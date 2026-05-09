<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffStrengthController extends Controller
{
    public function add()
    {
        return view('admin.staff_strength.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:255',
            'male' => 'required|integer|min:0',
            'female' => 'required|integer|min:0',
            'total' => 'required|integer|min:0',
            'order' => 'nullable|integer|min:0',
        ]);

        DB::table('staff_strengths')->insert([
            'category' => $request->category,
            'male' => (int) $request->male,
            'female' => (int) $request->female,
            'total' => (int) $request->total,
            'order' => $request->order ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Staff category added successfully');
    }

    public function index()
    {
        $data = DB::table('staff_strengths')->orderBy('order', 'asc')->get();
        return view('admin.staff_strength.index', compact('data'));
    }

    public function edit($id)
    {
        $staff = DB::table('staff_strengths')->where('id', $id)->first();
        return view('admin.staff_strength.edit', compact('staff'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category' => 'required|string|max:255',
            'male' => 'required|integer|min:0',
            'female' => 'required|integer|min:0',
            'total' => 'required|integer|min:0',
            'order' => 'nullable|integer|min:0',
        ]);

        DB::table('staff_strengths')->where('id', $id)->update([
            'category' => $request->category,
            'male' => (int) $request->male,
            'female' => (int) $request->female,
            'total' => (int) $request->total,
            'order' => $request->order ?? 0,
            'updated_at' => now(),
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff category updated successfully');
    }

    public function destroy($id)
    {
        DB::table('staff_strengths')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Staff category deleted successfully');
    }
}
