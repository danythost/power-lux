<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = \App\Domains\Projects\Project::with('user', 'lead')->latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }
}
