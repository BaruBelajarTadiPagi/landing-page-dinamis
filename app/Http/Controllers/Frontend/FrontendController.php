<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Client;
use App\Models\Home;
use App\Models\HomeImage;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Team;
use Illuminate\Http\Request;

class FrontendController extends Controller
{

    public function index()
    {
        $homes =  Home::all();
        $services = Service::all();
        $clients = Client::all();
        $settings = Setting::all();
        return view('frontend.index', compact('homes', 'services','clients', 'settings'));
    }

    public function listService()
    {
        $services = Service::all();
        return view('frontend.menu.service', compact('services'));
    }

    public function tentang()
    {
        return view('frontend.menu.tentang');
    }

    public function listAbout()
    {
        $abouts = About::all();
        $teams = Team::all();
        return view('frontend.menu.about', compact('abouts','teams'));
    }

    public function listProject()
    {
        $projects = Project::all();
        return view('frontend.menu.project', compact('projects'));
    }

    public function letsTalk()
    {
        $settings = Setting::all();
        return view('frontend.menu.letsTalk', compact('settings'));
    }
}
