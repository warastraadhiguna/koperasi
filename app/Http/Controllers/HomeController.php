<?php

namespace App\Http\Controllers;

use App\Models\MainBanner;
use App\Models\Slider;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'sliders' => Slider::orderBy('index')->where('index', ">", 0)->get(),
            'mainBanners' => MainBanner::orderBy('index')->where('index', ">", 0)->limit(2)->get(),
            // 'owners'  => Owner::orderBy('index')->get(),
            // 'projectCategories' => ProjectCategory::orderBy('index')->where('index', ">", "0")->get(),
            // 'blogs' => Blog::orderBy('index')->where('index', ">", "0")->limit(3)->get(),
            // 'teamMembers' => TeamMember::orderBy('index')->where('index', ">", "0")->get(),
            // 'projectTotal' => Project::count()
        ];
        return view('home.index', $data);
    }
}