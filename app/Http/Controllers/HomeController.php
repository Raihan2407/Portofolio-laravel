<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProjects = Project::where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();
        
        $skills = Skill::orderBy('category')->get();

        return view('home', compact('featuredProjects', 'skills'));
    }

    public function about()
    {
        return view('about');
    }

    public function skills()
    {
        $skills = Skill::orderBy('category')
            ->orderBy('proficiency', 'desc')
            ->get()
            ->groupBy('category');

        return view('skills', compact('skills'));
    }
}