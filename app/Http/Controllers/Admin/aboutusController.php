<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class aboutusController extends Controller
{
    //__Create__//
    public function create(){
        $about = DB::table('about_us')->first();
        return view('admin.about.add',compact('about'));
    }

    //__Store__//
    public function store(Request $request){
        $validatedData = $request->validate([
            'description' => 'required',
        ]);

        $exists = DB::table('about_us')->where('id', 1)->exists();
        if ($exists) {
            DB::table('about_us')->where('id', 1)->update([
                'description' => $request->description,
                'updated_at' => now(),
            ]);
        } else {
            DB::table('about_us')->insert([
                'id' => 1,
                'description' => $request->description,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success','Successfully Added');
    }
}
