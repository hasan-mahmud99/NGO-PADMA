<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Objective;
use Illuminate\Http\Request;

class objectivesController extends Controller
{
    public function index()
    {
        $objectives = Objective::orderBy('order', 'asc')->get();
        return view('admin.objectives.index', compact('objectives'));
    }

    public function create()
    {
        return view('admin.objectives.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'objective' => 'required|string',
            'order'     => 'nullable|integer|min:0',
        ]);

        Objective::create([
            'objective' => $request->objective,
            'order'     => $request->order ?? 0,
        ]);

        return redirect()->route('objectives.index')->with('success', 'Objective added successfully!');
    }

    public function edit($id)
    {
        $objective = Objective::findOrFail($id);
        return view('admin.objectives.edit', compact('objective'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'objective' => 'required|string',
            'order'     => 'nullable|integer|min:0',
        ]);

        $objective = Objective::findOrFail($id);
        $objective->update([
            'objective' => $request->objective,
            'order'     => $request->order ?? 0,
        ]);

        return redirect()->route('objectives.index')->with('success', 'Objective updated successfully!');
    }

    public function destroy($id)
    {
        Objective::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Objective deleted successfully!');
    }
}
