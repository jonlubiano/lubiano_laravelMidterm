<?php

namespace App\Http\Controllers;

use App\Models\projects;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $project = projects::all();
        return view('projects.index', compact('projects'));
    }
}
