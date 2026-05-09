<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class applicationController extends Controller
{
    public function create(){
        $application = DB::table('applications')->first();
        return view('admin.application.add',compact('application'));
    }

    public function store(Request $request)
    {
        $application = DB::table('applications')->first();

        //main logo
        if($main_logo = $request->file('main_logo'))
        {
            $request->validate([
                'image' => ['mimes:jpeg,png,jpg', 'max:500'],
            ]);

            if(!empty($application) && file_exists(public_path('images/application/' . $application->main_logo)))
            {
                @unlink(public_path('images/application/' . $application->main_logo));
            }
            $main_logo_path = public_path('images/application/');
            $main_logo_name = rand(100000, 999999)."main_logo." . $main_logo->getClientOriginalExtension();
            $main_logo->move($main_logo_path, $main_logo_name);
            $main_logo_path_name = $main_logo_name;
        }
        else
        {
            if(!empty($application) && isset($application->main_logo))
            {
                $main_logo_path_name = $application->main_logo;
            }
            else
            {
                $main_logo_path_name = '';
            }

        }

        //fav icon
        if($fev_icon = $request->file('fev_icon'))
        {
            $request->validate([
                'image' => ['mimes:jpeg,png,jpg', 'max:500'],
            ]);

            if(!empty($application) && file_exists(public_path('images/application/' . $application->fav_icon)))
            {
                @unlink(public_path('images/application/' . $application->fav_icon));
            }
            $fev_icon_extension = strtolower($fev_icon->getClientOriginalExtension());
            $fev_icon_name= 'favicond.' . $fev_icon_extension;
            $rootPublicPath = public_path();

            // Remove previous fixed favicon variants from root before saving the new file.
            foreach (['jpg', 'jpeg', 'png', 'ico', 'svg', 'webp'] as $oldExt) {
                $oldFavPath = $rootPublicPath . DIRECTORY_SEPARATOR . 'favicond.' . $oldExt;
                if (File::exists($oldFavPath)) {
                    @unlink($oldFavPath);
                }
            }

            $fev_icon->move($rootPublicPath, $fev_icon_name);

            // Backward compatibility: some deployments still reference /public/favicond.jpg.
            // Keep a jpg alias so favicon continues to work during/after deployment transitions.
            $uploadedFavPath = $rootPublicPath . DIRECTORY_SEPARATOR . $fev_icon_name;
            $legacyJpgPath = $rootPublicPath . DIRECTORY_SEPARATOR . 'favicond.jpg';
            if (File::exists($uploadedFavPath) && $legacyJpgPath !== $uploadedFavPath) {
                @copy($uploadedFavPath, $legacyJpgPath);
            }

            $fev_icon_path_name = $fev_icon_name;
        }
        else
        {
            if(!empty($application) && isset($application->fav_icon))
            {
                $fev_icon_path_name = $application->fav_icon;
            }
            else
            {
                $fev_icon_path_name = '';
            }

        }

        $matchThese = ['id' => 1];
        DB::table('applications')->updateOrInsert($matchThese,[
            'main_logo' => $main_logo_path_name,
            'fav_icon' => $fev_icon_path_name,
            'facebook' => $request->fb,
            'twitter' => $request->twitter,
            'instagram' => $request->insta,
            'youtube' => $request->youtube,
        ]);

        return redirect()->back()->with('success','Successfully Inserted Data');
    }

    

    // public function store(Request $request ){
    //     $validatedData = $request->validate([
    //         'logo' => 'required|mimes:jpg,png,jpeg,gif',
    //         'fav' => 'required|mimes:jpg,png,jpeg,gif',
    //         'fb' => 'required',
    //         'twitter' => 'required',
    //         'insta' => 'required',
    //         'youtube' => 'required',
    //     ]);

    //     $logo = '';
    //     if ($image = $request->file('logo')) {
    //         $logo = rand(10000, 99999) . "logo." . $image->getClientOriginalExtension();
    //         $image->move(public_path('images/application/'), $logo);
    //     }

    //     $favicon = '';
    //     if ($image = $request->file('fav')) {
    //         $favicon = rand(10000, 99999) . "fav." . $image->getClientOriginalExtension();
    //         $image->move(public_path('images/application/'), $favicon);
    //     }

    // $application =[
    //     'main_logo' => $logo,
    //     'fav_icon' => $favicon,
    //     'facebook' => $request->fb,
    //     'twitter' => $request->twitter,
    //     'instagram' => $request->insta,
    //     'youtube' => $request->youtube
    // ];

    // DB::table('applications')->insert($application);
    // return redirect()->back()->with('success', 'Successfully inserted data');

    // }

    // index
    public function index()
    {
        $applications = DB::table('applications')->get();
        return view('admin.application.index', compact('applications'));
    }
}
