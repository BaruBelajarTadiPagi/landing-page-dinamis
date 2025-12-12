<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientFormRequest;
use App\Models\Client;
use App\Models\ClientImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ClientController extends Controller
{
    public function index()
    {
        $clients =  Client::all();
        return view('admin.client.index', compact('clients'));
    }

    public function create()
    {
        $clients =  Client::all();
        return view('admin.client.create', compact('clients'));
    }

    public function store(ClientFormRequest $request)
    {
        $validatedData = $request->validated();

        $client = Client::create([
            'name' => $validatedData['name'],
        ]);

        if($request->hasFile('image')){
            $uploadPath = 'uploads/client/';

            $i = 1;
            foreach($request->file('image') as $imageFile){
                $extention = $imageFile->getClientOriginalExtension();
                $filename = time().$i++.'.'.$extention;
                $imageFile->move($uploadPath, $filename);
                $finalImagePathName = $uploadPath.$filename;

                $client->clientImages()->create([
                    'client_id' => $client->id,
                    'image' => $finalImagePathName,
                ]);
            }
        }

        $client->save();

        return redirect('/admin/client')->with('message', 'Product Added Succesfully');
    }

    public function edit(int $client_id)
    {
        $client =  Client::findOrFail($client_id);
        return view('admin.client.edit', compact('client'));
    }

    public function update(ClientFormRequest $request, int $client_id)
    {
        $validatedData = $request->validated();

        $client = Client::where('id', $client_id)->first();
        
        if($client)
        {
            $client->update([
                'name' => $validatedData['name'],
            ]);

            if($request->hasFile('image')){
                $uploadPath = 'uploads/client/';
    
                $i = 1;
                foreach($request->file('image') as $imageFile){
                    $extention = $imageFile->getClientOriginalExtension();
                    $filename = time().$i++.'.'.$extention;
                    $imageFile->move($uploadPath, $filename);
                    $finalImagePathName = $uploadPath.$filename;
    
                    $client->clientImages()->create([
                        'client_id' => $client->id,
                        'image' => $finalImagePathName,
                    ]);
                }
            }
    
            return redirect('/admin/client')->with('message', 'Team Updated Succesfully');
        
        }
        else
        {
            return redirect('admin/client')->with('message','No Such Team Id Found');
        }
    }

    public function destroyImage(int $client_image_id)
    {
        $clientImage = ClientImage::findOrFail($client_image_id);
        if(File::exists($clientImage->image))
        {
            File::delete($clientImage->image);
        }
        $clientImage->delete();
        return redirect()->back()->with('message','Client Image  Deleted');
    }

    public function destroy(int $client_id)
    {
        $client = Client::findOrFail($client_id);
        if($client->clientImages())
        {
            foreach($client->clientImages() as $image)
            {
                if(File::exists($image->image))
                {
                    File::delete($image->image);
                }
            }
        }

        $client->delete();
        return redirect()->back()->with('message','Team Deleted with image');
    }
}
