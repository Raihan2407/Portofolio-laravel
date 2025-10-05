<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'all');
        
        $query = Project::latest();
        
        if ($category !== 'all') {
            $query->where('category', $category);
        }
        
        $projects = $query->get();
        
        return view('portfolio', compact('projects', 'category'));
    }

    public function show($id)
    {
        $project = Project::findOrFail($id);
        
        return view('portfolio-detail', compact('project'));
    }
}