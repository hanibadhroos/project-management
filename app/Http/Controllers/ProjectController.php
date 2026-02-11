<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{

    public function index()
    {
        $projects = Cache::remember('projects_list', 60, function () {
            return Project::with('creator')->get();
        });
        return response()->json($projects, 200);
    }


    public function show($id)
    {
        $project = Project::with('tasks')->find($id);
        if(!$project) return response()->json(['message'=>'Project not found'],404);
        return response()->json($project);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string',
            'description'=>'nullable|string',
            'start_date'=>'required|date',
            'end_date'=>'required|date',
        ]);

        $project = Project::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'start_date'=>$request->start_date,
            'end_date'=>$request->end_date,
            'created_by'=>$request->user()->id
        ]);

        Cache::forget('projects_list');

        return response()->json($project,201);
    }

    public function update(Request $request,$id)
    {
        $project = Project::find($id);
        if(!$project) return response()->json(['message'=>'Project not found'],404);

        $project->update($request->only(['title','description','start_date','end_date']));

        Cache::forget('projects_list');

        return response()->json($project);
    }

    public function destroy($id)
    {
        $project = Project::find($id);
        if(!$project) return response()->json(['message'=>'Project not found'],404);

        $project->delete();

        Cache::forget('projects_list');

        return response()->json(['message'=>'Project deleted']);
    }

}
