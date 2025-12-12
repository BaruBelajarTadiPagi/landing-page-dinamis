<?php

namespace App\Http\Controllers\Admin\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingFormRequest;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('admin.menu.setting.index', compact('settings'));
    }

    public function edit(int $setting_id)
    {
        $settings =  Setting::findOrFail($setting_id);
        return view('admin.menu.setting.edit', compact('settings'));
    }

    public function update(SettingFormRequest $request, int $setting_id)
    {
        $validatedData = $request->validated();

        $setting = Setting::where('id', $setting_id)->first();
        $setting->update([

            'linkedin' => $validatedData['linkedin'] ,
            'facebook' => $validatedData['facebook'] ,
            'phone' => $validatedData['phone'] ,
            'instagram' => $validatedData['instagram'] ,
            'address1' => $validatedData['address1'] ,
            'address2' => $validatedData['address2'] ,
            'email1' => $validatedData['email1'] ,
            'email2' => $validatedData['email2'] ,
            'phone_admin1' => $validatedData['phone_admin1'] ,
            'phone_admin2' => $validatedData['phone_admin2'] ,
        ]);

        return redirect('/admin/setting')->with('message', 'Setting Updated Succesfully');
    }
}
