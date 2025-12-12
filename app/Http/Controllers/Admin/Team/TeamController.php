<?php

namespace App\Http\Controllers\Admin\Team;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamFormRequest;
use App\Models\Team;
use App\Models\TeamImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TeamController extends Controller
{
    public function index()
    {
        $teams =  Team::all();
        return view('admin.menu.team.index', compact('teams'));
    }

    public function create()
    {
        $teams =  Team::all();
        return view('admin.menu.team.create', compact('teams'));
    }

    public function store(TeamFormRequest $request)
    {
        $validatedData = $request->validated();

        $team = Team::create([
            'name' => $validatedData['name'],
            'position' => $validatedData['position'],
        ]);

        if($request->hasFile('image')){
            $uploadPath = 'uploads/team/';

            $i = 1;
            foreach($request->file('image') as $imageFile){
                $extention = $imageFile->getClientOriginalExtension();
                $filename = time().$i++.'.'.$extention;
                $imageFile->move($uploadPath, $filename);
                $finalImagePathName = $uploadPath.$filename;

                $team->teamImages()->create([
                    'team_id' => $team->id,
                    'image' => $finalImagePathName,
                ]);
            }
        }

        $team->save();

        return redirect('/admin/team')->with('message', 'Product Added Succesfully');
    }

    public function edit(int $team_id)
    {
        $team =  Team::findOrFail($team_id);
        return view('admin.menu.team.edit', compact('team'));
    }

    public function update(TeamFormRequest $request, int $team_id)
    {
        $validatedData = $request->validated();

        $team = Team::where('id', $team_id)->first();
        if($team)
        {
            $team->update([
                'name' => $validatedData['name'],
                'position' => $validatedData['position'],
            ]);

            if($request->hasFile('image')){
                $uploadPath = 'uploads/team/';
    
                $i = 1;
                foreach($request->file('image') as $imageFile){
                    $extention = $imageFile->getClientOriginalExtension();
                    $filename = time().$i++.'.'.$extention;
                    $imageFile->move($uploadPath, $filename);
                    $finalImagePathName = $uploadPath.$filename;
    
                    $team->teamImages()->create([
                        'team_id' => $team->id,
                        'image' => $finalImagePathName,
                    ]);
                }
            }
    
            return redirect('/admin/team')->with('message', 'Team Updated Succesfully');
        
        }
        else
        {
            return redirect('admin/team')->with('message','No Such Team Id Found');
        }
    }

    public function destroyImage(int $team_image_id)
    {
        $teamImage = TeamImage::findOrFail($team_image_id);
        if(File::exists($teamImage->image))
        {
            File::delete($teamImage->image);
        }
        $teamImage->delete();
        return redirect()->back()->with('message','Profil Image Team Deleted');
    }

    public function destroy(int $team_id)
    {
        $team = Team::findOrFail($team_id);
        if($team->teamImages())
        {
            foreach($team->teamImages() as $image)
            {
                if(File::exists($image->image))
                {
                    File::delete($image->image);
                }
            }
        }

        $team->delete();
        return redirect()->back()->with('message','Team Deleted with image');
    }
}
