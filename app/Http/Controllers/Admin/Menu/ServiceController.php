<?php

namespace App\Http\Controllers\Admin\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceFormRequest;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Models\ServiceImage;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.menu.service.index', compact('services'));
    }

    public function create()
    {
        return view('admin.menu.service.create');
    }

    public function store(ServiceFormRequest $request)
    {
        $validatedData = $request->validated();

        $service = Service::create([
            'title' => $validatedData['title'],
            'title_description' => $validatedData['title_description'],
        ]);

        if($request->hasFile('image')){
            $uploadPath = 'uploads/service/';

            $i = 1;
            foreach($request->file('image') as $imageFile){
                $extention = $imageFile->getClientOriginalExtension();
                $filename = time().$i++.'.'.$extention;
                $imageFile->move($uploadPath, $filename);
                $finalImagePathName = $uploadPath.$filename;

                $service->serviceImages()->create([
                    'service_id' => $service->id,
                    'image' => $finalImagePathName,
                ]);
            }
        }

        $service->save();

        return redirect('/admin/service')->with('message', 'Service Added Succesfully');
    }

    public function edit(Service $service)
    {
        return view('admin.menu.service.edit', compact('service'));
    }

    public function update(ServiceFormRequest $request, int $service_id)
    {
        $validatedData = $request->validated();

        $service = Service::where('id', $service_id)->first();
        if($service)
        {
            $service->update([
                'title' => $validatedData['title'],
                'title_description' => $validatedData['title_description'],
            ]);

            if($request->hasFile('image')){
                $uploadPath = 'uploads/service/';

                $i = 1;
                foreach($request->file('image') as $imageFile){
                    $extention = $imageFile->getClientOriginalExtension();
                    $filename = time().$i++.'.'.$extention;
                    $imageFile->move($uploadPath, $filename);
                    $finalImagePathName = $uploadPath.$filename;

                    $service->serviceImages()->create([
                        'service_id' => $service->id,
                        'image' => $finalImagePathName,
                    ]);
                }
            }

            return redirect('/admin/service')->with('message', 'Service Updated Succesfully');

        }
        else
        {
            return redirect('admin/service')->with('message','No Such Service Id Found');
        }
    }

    public function destroyImage(int $service_image_id)
    {
        $serviceImage = ServiceImage::findOrFail($service_image_id);
        if(File::exists($serviceImage->image))
        {
            File::delete($serviceImage->image);
        }
        $serviceImage->delete();
        return redirect()->back()->with('message','Project Image Team Deleted');
    }

    public function destroy(int $service_id)
    {
        $service = Service::findOrFail($service_id);
        $service->delete();
        return redirect()->back()->with('message','Service Deleted  with all its image');
    }

    public function sortable(Request $request)
    {
        if(!empty($request->photo_id))
        {
            $index = 1;
            foreach($request->photo_id as $photo_id)
            {
                $image = ServiceImage::getSingle($photo_id);
                $image->order_by = $index;
                $image->save();

                $index++;
            }
        }
        $json['success'] = true;
        echo json_encode($json);
    }
}
