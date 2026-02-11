<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssigned;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    public function index($project_id)
    {
        $tasks = Task::where('project_id', $project_id)->with('assignedUser')->get();
        return response()->json($tasks);
    }

    public function show($id)
    {
        $task = Task::with('comments','assignedUser')->find($id);
        if(!$task) return response()->json(['message'=>'Task not found'],404);
        return response()->json($task);
    }

    public function store(Request $request,$project_id)
    {
        $request->validate([
            'title'=>'required|string',
            'description'=>'nullable|string',
            'status'=>'required|in:pending,in-progress,done',
            'due_date'=>'required|date',
            'assigned_to'=>'required|exists:users,id',
        ]);

        $task = Task::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>$request->status,
            'due_date'=>$request->due_date,
            'project_id'=>$project_id,
            'assigned_to'=>$request->assigned_to,
        ]);

        $user = User::find($request->assigned_to);

        $user->notify((new TaskAssigned($task))->delay(now()->addSeconds(5)));


        return response()->json($task,201);
    }

    public function update(Request $request,$id)
    {
        $task = Task::find($id);
        if(!$task) return response()->json(['message'=>'Task not found'],404);

        // يمكن للـ Manager أو assigned user فقط تعديل المهمة
        if($request->user()->role!='manager' && $request->user()->id!=$task->assigned_to)
            return response()->json(['message'=>'Forbidden'],403);

        $task->update($request->only(['title','description','status','due_date','assigned_to']));
        return response()->json($task);
    }

    public function destroy($id)
    {
        $task = Task::find($id);
        if(!$task) return response()->json(['message'=>'Task not found'],404);

        // فقط Manager يمكنه الحذف
        if(auth()->user()->role!='manager') return response()->json(['message'=>'Forbidden'],403);

        $task->delete();
        return response()->json(['message'=>'Task deleted']);
    }

    public function Filtering(Request $request){
        if($request->title !== null && $request->Status !== null){
            $tasks = Task::filterByStatus($request->status)->searchByTitle($request->title)->get();
        }
        elseif ($request->title !== null){
            $tasks = Task::searchByTitle($request->title)->get();
        }
        else{
            $task = Task::filterByStatus($request->status)->get();
        }

        return response()->json($tasks, 200);
    }

}
