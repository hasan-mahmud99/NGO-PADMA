<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class newsController extends Controller
{
    // add
    public function add()
    {
        return view('admin.latest_news.add');
    }
    // Store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|mimes:jpg,png,jpeg,gif',
            'images.*' => 'nullable|mimes:jpg,png,jpeg,gif|max:5120', // Max 5MB per image
        ]);

        // Handle main image
        $imageName = '';
        if($image = $request->file('image')){
            $imageName = rand(10000,99999) . "news." . $image->getClientOriginalExtension();
            $image->move(public_path('images/news/'),$imageName);
        }

        // Handle multiple images
        $additionalImages = [];
        if($request->hasFile('images')){
            foreach($request->file('images') as $img){
                $imgName = rand(10000,99999) . "news_" . time() . "." . $img->getClientOriginalExtension();
                $img->move(public_path('images/news/'),$imgName);
                $additionalImages[] = $imgName;
            }
        }

        $news = array(
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
            'images' => !empty($additionalImages) ? json_encode($additionalImages) : null
        );

        DB::table('latest_news')->insert($news);
        return redirect()->back()->with('success', 'Successfully inserted data');
    }

    // index
    public function index()
    {
        $news = DB::table('latest_news')->get();
        return view('admin.latest_news.index', compact('news'));
    }

    // Destroy
    public function destroy($id)
    {
        $news = DB::table('latest_news')->where('id',$id)->first();
        
        // Delete main image
        $oldImageName = public_path('images/news/'.$news->image);
        if(file_exists($oldImageName)){
            @unlink($oldImageName);
        }

        // Delete additional images
        if($news->images){
            $additionalImages = json_decode($news->images, true);
            if(is_array($additionalImages)){
                foreach($additionalImages as $img){
                    $imgPath = public_path('images/news/'.$img);
                    if(file_exists($imgPath)){
                        @unlink($imgPath);
                    }
                }
            }
        }

        DB::table('latest_news')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Successfully Deleted News');
    }

    // Edit
    public function edit($id)
    {
        $news = DB::table('latest_news')->where('id', $id)->first();
        return view('admin.latest_news.edit', compact('news'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'images.*' => 'nullable|mimes:jpg,png,jpeg,gif|max:5120',
        ]);

        $news = DB::table('latest_news')->where('id',$id)->first();

        // Handle main image
        $imageName = $news->image;
        $oldImageName = public_path('images/news/'.$news->image);

        // Check if main image should be deleted
        if($request->has('delete_main_image') && $request->delete_main_image == 1){
            if(file_exists($oldImageName)){
                @unlink($oldImageName);
            }
            $imageName = ''; // Will be replaced by first additional image or require new upload
        }

        // Handle new main image upload
        if($image = $request->file('image')){
            if(file_exists($oldImageName) && $imageName == $news->image){
                @unlink($oldImageName);
            }
            $imageName = rand(10000,99999) . "news." . $image->getClientOriginalExtension();
            $image->move(public_path('images/news'), $imageName);
        }

        // Handle additional images
        $existingImages = $news->images ? json_decode($news->images, true) : [];
        
        // Add new images if uploaded
        if($request->hasFile('images')){
            foreach($request->file('images') as $img){
                $imgName = rand(10000,99999) . "news_" . time() . rand(10,99) . "." . $img->getClientOriginalExtension();
                $img->move(public_path('images/news/'),$imgName);
                $existingImages[] = $imgName;
            }
        }

        // Handle image deletions if requested
        if($request->has('delete_images')){
            $deleteImages = $request->delete_images; // Array of image names to delete
            foreach($deleteImages as $delImg){
                $imgPath = public_path('images/news/'.$delImg);
                if(file_exists($imgPath)){
                    @unlink($imgPath);
                }
                $existingImages = array_diff($existingImages, [$delImg]);
            }
        }

        // If main image was deleted and no new one uploaded, promote first additional image
        if(empty($imageName) && !empty($existingImages)){
            $imageName = array_shift($existingImages);
        }

        $newsData = array(
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
            'images' => !empty($existingImages) ? json_encode(array_values($existingImages)) : null
        );

        DB::table('latest_news')->where('id', $id)->update($newsData);
        return redirect()->back()->with('update', 'Successfully Updated News');
    }
}
