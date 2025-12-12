<?php

namespace App\Http\Controllers\Admin\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectFormRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\TeamImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    public function index()
    {
        $projects =  Project::all();
        return view('admin.menu.project.index', compact('projects'));
    }

    public function create()
    {
        $projects =  Project::all();
        return view('admin.menu.project.create', compact('projects'));
    }

    public function store(ProjectFormRequest $request)
    {
        $validatedData = $request->validated();

        $project = Project::create([
            'title' => $validatedData['title'],
            'title_description' => $validatedData['title_description'],
        ]);

        if($request->hasFile('image')){
            $uploadPath = 'uploads/project/';

            $i = 1;
            foreach($request->file('image') as $imageFile){
                $extention = $imageFile->getClientOriginalExtension();
                $filename = time().$i++.'.'.$extention;
                $imageFile->move($uploadPath, $filename);
                $finalImagePathName = $uploadPath.$filename;

                $project->projectImages()->create([
                    'project_id' => $project->id,
                    'image' => $finalImagePathName,
                ]);
            }
        }

        $project->save();

        return redirect('/admin/project')->with('message', 'Project Added Succesfully');
    }

    public function edit(int $project_id)
    {
        $project =  Project::findOrFail($project_id);
        return view('admin.menu.project.edit', compact('project'));
    }

    public function update(ProjectFormRequest $request, int $project_id)
    {
        $validatedData = $request->validated();

        $project = Project::where('id', $project_id)->first();
        if($project)
        {
            $project->update([
                'title' => $validatedData['title'],
                'title_description' => $validatedData['title_description'],
            ]);

            if($request->hasFile('image')){
                $uploadPath = 'uploads/project/';

                $i = 1;
                foreach($request->file('image') as $imageFile){
                    $extention = $imageFile->getClientOriginalExtension();
                    $filename = time().$i++.'.'.$extention;
                    $imageFile->move($uploadPath, $filename);
                    $finalImagePathName = $uploadPath.$filename;

                    $project->projectImages()->create([
                        'project_id' => $project->id,
                        'image' => $finalImagePathName,
                    ]);
                }
            }

            return redirect('/admin/project')->with('message', 'Team Updated Succesfully');

        }
        else
        {
            return redirect('admin/project')->with('message','No Such Team Id Found');
        }
    }

    public function destroyImage(int $project_image_id)
    {
        $projectImage = ProjectImage::findOrFail($project_image_id);
        if(File::exists($projectImage->image))
        {
            File::delete($projectImage->image);
        }
        $projectImage->delete();
        return redirect()->back()->with('message','Project Image Team Deleted');
    }

    public function destroy(int $project_id)
    {
        $project = Project::findOrFail($project_id);
        if($project->projectImages())
        {
            foreach($project->projectImages() as $image)
            {
                if(File::exists($image->image))
                {
                    File::delete($image->image);
                }
            }
        }

        $project->delete();
        return redirect()->back()->with('message','Project Deleted with image');
    }

    public function sortable(Request $request)
    {
        if(!empty($request->photo_id))
        {
            $index = 1;
            foreach($request->photo_id as $photo_id)
            {
                $image = ProjectImage::getSingle($photo_id);
                $image->order_by = $index;
                $image->save();

                $index++;
            }
        }
        $json['success'] = true;
        echo json_encode($json);
    }
}
