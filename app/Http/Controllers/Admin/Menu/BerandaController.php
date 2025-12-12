<?php

namespace App\Http\Controllers\Admin\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\HomeFormRequest;
use App\Models\Home;
use App\Models\HomeImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BerandaController extends Controller
{
    public function index()
    {
        $homes =  Home::all();
        $imageHomes = HomeImage::all();
        return view('admin.beranda.index', compact('homes', 'imageHomes'));
    }

    public function create()
    {
        $homes =  Home::all();
        return view('admin.beranda.create', compact('homes'));
    }

    public function store(HomeFormRequest $request)
    {
        $validatedData = $request->validated();

        $home = Home::create([
            'title' => $validatedData['title'],
            'title_description' => $validatedData['title_description'],
            'youtube' => $validatedData['youtube'],
        ]);

        if($request->hasFile('image')){
            $uploadPath = 'uploads/home/';

            $i = 1;
            foreach($request->file('image') as $imageFile){
                $extention = $imageFile->getClientOriginalExtension();
                $filename = time().$i++.'.'.$extention;
                $imageFile->move($uploadPath, $filename);
                $finalImagePathName = $uploadPath.$filename;

                $home->homeImages()->create([
                    'home_id' => $home->id,
                    'image' => $finalImagePathName,
                ]);
            }
        }

        $home->save();

        return redirect('/admin/home')->with('message', 'Home Added Succesfully');
    }

    public function edit(int $home_id)
    {
        $home = Home::findOrFail($home_id);
        return view('admin.beranda.edit', compact('home'));
    }

    public function update(HomeFormRequest $request, int $home_id)
    {
        $validatedData = $request->validated();

        $home = Home::where('id', $home_id)->first();
        if($home)
        {
            $home->update([
                'title' => $validatedData['title'],
                'title_description' => $validatedData['title_description'],
                'youtube' => $validatedData['youtube'],
            ]);

            if($request->hasFile('image')){
                $uploadPath = 'uploads/home/';
    
                $i = 1;
                foreach($request->file('image') as $imageFile){
                    $extention = $imageFile->getClientOriginalExtension();
                    $filename = time().$i++.'.'.$extention;
                    $imageFile->move($uploadPath, $filename);
                    $finalImagePathName = $uploadPath.$filename;
    
                    $home->homeImages()->create([
                        'home_id' => $home->id,
                        'image' => $finalImagePathName,
                    ]);
                }
            }
    
            return redirect('/admin/home')->with('message', 'home Updated Succesfully');
        
        }
        else
        {
            return redirect('admin/home')->with('message','No Such home Id Found');
        }
    }

    public function destroyImage(int $home_image_id)
    {
        $homeImage = HomeImage::findOrFail($home_image_id);
        if(File::exists($homeImage->image))
        {
            File::delete($homeImage->image);
        }
        $homeImage->delete();
        return redirect()->back()->with('message','Home Image Team Deleted');
    }

    public function destroy(int $home_id)
    {
        $home = Home::findOrFail($home_id);
        if($home->homeImages())
        {
            foreach($home->homeImages() as $image)
            {
                if(File::exists($image->image))
                {
                    File::delete($image->image);
                }
            }
        }

        $home->delete();
        return redirect()->back()->with('message','Home Deleted with image');
    }

    public function sortable(Request $request)
    {
        if(!empty($request->photo_id))
        {
            $index = 1;
            foreach($request->photo_id as $photo_id)
            {
                $image = HomeImage::getSingle($photo_id);
                $image->order_by = $index;
                $image->save();

                $index++;
            }
        }
        $json['success'] = true;
        echo json_encode($json);
    }

}
