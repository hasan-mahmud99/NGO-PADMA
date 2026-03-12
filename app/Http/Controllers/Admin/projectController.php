<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class projectController extends Controller
{
    // add
    public function add(){
        $programs = DB::table('programs')->orderBy('title')->get();
        return view('admin.ongoing_project.add', compact('programs'));
    }
    // Store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|mimes:jpeg,png,jpg',
            'images.*' => 'nullable|mimes:jpg,png,jpeg,gif|max:5120',
        ]);

        // Handle main image
        $imageName = '';
        if ($image = $request->file('image')) {
            $imageName = rand(1000000, 9999999) . "project." . $image->getClientOriginalExtension();
            $image->move(public_path('images/project'), $imageName);
        }

        // Handle multiple images
        $additionalImages = [];
        if($request->hasFile('images')){
            foreach($request->file('images') as $img){
                $imgName = rand(10000,99999) . "project_" . time() . "." . $img->getClientOriginalExtension();
                $img->move(public_path('images/project/'),$imgName);
                $additionalImages[] = $imgName;
            }
        }

        $project = array(
            'program_id' => $request->program_id,
            'title'      => $request->title,
            'description'=> $request->description,
            'image'      => $imageName,
            'images'     => !empty($additionalImages) ? json_encode($additionalImages) : null,
            'end_date'   => $request->end_date,
            'partner'    => $request->partner ?: null,
        );

        DB::table('ongoing_project')->insert($project);
        return redirect()->back()->with('success', 'Successfully inserted data');
    }

    // Auto-move expired projects in index() method implementation incomplete above, fixing...
    // The previous edit inserted the helper but broke the class structure slightly or missed context.
    // Let's redefine index properly with the loop integrated.

    // index
    public function index(){
        // Check for expired projects
        $expiredProjects = DB::table('ongoing_project')
                            ->whereNotNull('end_date')
                            ->where('end_date', '<', date('Y-m-d'))
                            ->get();

        foreach($expiredProjects as $expProject) {
            $this->moveToArchive($expProject->id);
        }

        $project = DB::table('ongoing_project')
            ->leftJoin('programs', 'ongoing_project.program_id', '=', 'programs.id')
            ->select('ongoing_project.*', 'programs.title as program_title')
            ->orderBy('ongoing_project.id', 'desc')
            ->get();
        return view('admin.ongoing_project.index', compact('project'));
    }

    protected function moveToArchive($id) {
        $project = DB::table('ongoing_project')->where('id', $id)->first();
        if (!$project) return;

        $archiveData = [
            'name' => $project->title,
            'description' => $project->description,
            'image' => $project->image,
            'partners' => '',
            'to_date' => $project->end_date ?? date('Y-m-d'),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::table('projects')->insert($archiveData);
        DB::table('ongoing_project')->where('id', $id)->delete();
    }

    // Destroy
    public function destroy($id){
        $project = DB::table('ongoing_project')->where('id',$id)->first();
        
        // Delete main image
        $oldImageName = public_path('images/project/'.$project->image);
        if(file_exists($oldImageName)){
            @unlink($oldImageName);
        }

        // Delete additional images
        if($project->images){
            $additionalImages = json_decode($project->images, true);
            if(is_array($additionalImages)){
                foreach($additionalImages as $img){
                    $imgPath = public_path('images/project/'.$img);
                    if(file_exists($imgPath)){
                        @unlink($imgPath);
                    }
                }
            }
        }

        DB::table('ongoing_project')->where('id',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Project');
    }

    // Edit
    public function edit($id){
        $project = DB::table('ongoing_project')->where('id',$id)->first();
        $programs = DB::table('programs')->orderBy('title')->get();
        return view('admin.ongoing_project.edit', compact('project', 'programs'));
    }

    // Update
    public function update(Request $request, $id){
        $validated = $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'title' => 'required',
            'description' => 'required',
            'images.*' => 'nullable|mimes:jpg,png,jpeg,gif|max:5120',
        ]);

        $project = DB::table('ongoing_project')->where('id',$id)->first();

        // Handle main image
        $imageName = $project->image;
        $oldImageName = public_path('images/project/'.$project->image);

        // Check if main image should be deleted
        if($request->has('delete_main_image') && $request->delete_main_image == 1){
            if(file_exists($oldImageName)){
                @unlink($oldImageName);
            }
            $imageName = ''; // Will be replaced by first additional image or require new upload
        }

        // Handle new main image upload
        if($image = $request->file('image')){
            if(file_exists($oldImageName) && $imageName == $project->image){
                @unlink($oldImageName);
            }
            $imageName = rand(10000,99999). "project." . $image->getClientOriginalExtension();
            $image->move(public_path('images/project'),$imageName);
        }

        // Handle additional images
        $existingImages = $project->images ? json_decode($project->images, true) : [];
        
        // Add new images if uploaded
        if($request->hasFile('images')){
            foreach($request->file('images') as $img){
                $imgName = rand(10000,99999) . "project_" . time() . rand(10,99) . "." . $img->getClientOriginalExtension();
                $img->move(public_path('images/project/'),$imgName);
                $existingImages[] = $imgName;
            }
        }

        // Handle image deletions if requested
        if($request->has('delete_images')){
            $deleteImages = $request->delete_images;
            foreach($deleteImages as $delImg){
                $imgPath = public_path('images/project/'.$delImg);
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

        $projectData = array(
            'program_id' => $request->program_id,
            'title'      => $request->title,
            'description'=> $request->description,
            'image'      => $imageName,
            'images'     => !empty($existingImages) ? json_encode(array_values($existingImages)) : null,
            'end_date'   => $request->end_date,
            'partner'    => $request->partner ?: null,
        );

        DB::table('ongoing_project')->where('id',$id)->update($projectData);

        // Check for immediate move to archive
        if ($request->has('move_to_archive') && $request->move_to_archive == 1) {
            $this->moveToArchive($id);
            return redirect()->route('project.index')->with('success', 'Project moved to archive successfully');
        }

        return redirect()->back()->with('update', 'Successfully Updated data');
    }
}
