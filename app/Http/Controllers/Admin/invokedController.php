<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class invokedController extends Controller
{
    //__Create__//
    public function create()
    {
        return view('admin.invoked.add');
    }

    //__store__//
    public function store(Request $request)
    {
        $validatedDate = $request->validate([
            'name' => 'required',
            'file' => 'required|mimes:pdf,jpg,png,jpeg',
        ]);

        $fileName = '';
        if ($file = $request->file('file')) {
            $fileName = rand(10000, 99999) . 'invoked.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/invoked/'), $fileName);
        }

        $thumbnailName = '';
        if ($thumb = $request->file('thumbnail')) {
            $request->validate(['thumbnail' => 'mimes:jpg,png,jpeg|max:2048']);
            $thumbnailName = rand(10000, 99999) . 'career_thumb.' . $thumb->getClientOriginalExtension();
            $thumb->move(public_path('images/invoked/'), $thumbnailName);
        }

        DB::table('invoked')->insert([
            'name'      => $request->name,
            'file'      => $fileName,
            'thumbnail' => $thumbnailName,
        ]);
        return redirect()->back()->with('success', 'Successfully Uploaded');
    }

    //__index__//
    public function index()
    {
        $file = DB::table('invoked')->get();
        return view('admin.invoked.index', compact('file'));
    }

    //__delete__//
    public function destroy($id)
    {
        $row = DB::table('invoked')->where('id', $id)->first();

        foreach (['file', 'thumbnail'] as $col) {
            if (!empty($row->$col)) {
                $path = public_path('images/invoked/' . $row->$col);
                if (file_exists($path)) @unlink($path);
            }
        }

        DB::table('invoked')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Successfully Deleted');
    }

    //__edit__//
    public function edit($id)
    {
        $file = DB::table('invoked')->where('id', $id)->first();
        return view('admin.invoked.edit', compact('file'));
    }

    //update//
    public function update(Request $request, $id)
    {
        $validatedDate = $request->validate([
            'name' => 'required',
        ]);

        $files = DB::table('invoked')->where('id', $id)->first();

        $fileName = '';
        $oldFile = public_path('images/invoked/' . $files->file);

        if ($file = $request->file('file')) {
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
            $fileName = rand(10000, 99999) . 'invoked.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/invoked/'), $fileName);
        } else {
            $fileName = $files->file;
        }

        $thumbnailName = $files->thumbnail ?? '';
        if ($thumb = $request->file('thumbnail')) {
            $request->validate(['thumbnail' => 'mimes:jpg,png,jpeg|max:2048']);
            if (!empty($files->thumbnail) && file_exists(public_path('images/invoked/' . $files->thumbnail))) {
                @unlink(public_path('images/invoked/' . $files->thumbnail));
            }
            $thumbnailName = rand(10000, 99999) . 'career_thumb.' . $thumb->getClientOriginalExtension();
            $thumb->move(public_path('images/invoked/'), $thumbnailName);
        }

        DB::table('invoked')->where('id', $id)->update([
            'name'      => $request->name,
            'file'      => $fileName,
            'thumbnail' => $thumbnailName,
        ]);
        return redirect()->back()->with('success', 'Successfully Updated');
    }
}
